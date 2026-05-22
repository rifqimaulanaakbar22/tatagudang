<?php

namespace App\Models;

use App\Enums\ShipmentPriority;
use App\Enums\ShipmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shipment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tracking_number',
        'status',
        'driver_id',
        'customer_id',
        'route_id',
        'created_by',
        'origin_address',
        'origin_latitude',
        'origin_longitude',
        'destination_address',
        'destination_latitude',
        'destination_longitude',
        'scheduled_date',
        'picked_up_at',
        'delivered_at',
        'total_weight_kg',
        'total_items',
        'priority',
        'notes',
        'failure_reason',
    ];

    protected function casts(): array
    {
        return [
            'status' => ShipmentStatus::class,
            'priority' => ShipmentPriority::class,
            'scheduled_date' => 'date',
            'picked_up_at' => 'datetime',
            'delivered_at' => 'datetime',
            'total_weight_kg' => 'decimal:2',
            'total_items' => 'integer',
            'origin_latitude' => 'decimal:7',
            'origin_longitude' => 'decimal:7',
            'destination_latitude' => 'decimal:7',
            'destination_longitude' => 'decimal:7',
        ];
    }

    /**
     * Boot the model — auto-generate tracking number.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Shipment $shipment) {
            if (empty($shipment->tracking_number)) {
                $shipment->tracking_number = static::generateTrackingNumber();
            }
        });
    }

    /**
     * Generate a unique tracking number: DTK-YYYYMMDD-XXXX
     */
    public static function generateTrackingNumber(): string
    {
        $date = now()->format('Ymd');
        $prefix = "DTK-{$date}-";

        $lastShipment = static::withTrashed()
            ->where('tracking_number', 'like', "{$prefix}%")
            ->orderBy('tracking_number', 'desc')
            ->first();

        if ($lastShipment) {
            $lastNumber = (int) str_replace($prefix, '', $lastShipment->tracking_number);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get the driver assigned to this shipment.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Get the customer receiving this shipment.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the route for this shipment.
     */
    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    /**
     * Get the admin user who created this shipment.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all items in this shipment.
     */
    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    /**
     * Get the tracking history timeline.
     */
    public function trackingHistories(): HasMany
    {
        return $this->hasMany(TrackingHistory::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get delivery proof records.
     */
    public function deliveryProofs(): HasMany
    {
        return $this->hasMany(DeliveryProof::class);
    }

    /**
     * Scope: filter by status.
     */
    public function scopeByStatus($query, ShipmentStatus $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: shipments scheduled for today.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('scheduled_date', today());
    }

    /**
     * Scope: shipments that are currently in progress.
     */
    public function scopeInProgress($query)
    {
        return $query->whereIn('status', [
            ShipmentStatus::Assigned,
            ShipmentStatus::PickedUp,
            ShipmentStatus::InTransit,
            ShipmentStatus::Arrived,
        ]);
    }

    /**
     * Check if shipment is completed (delivered or returned).
     */
    public function isCompleted(): bool
    {
        return in_array($this->status, [
            ShipmentStatus::Delivered,
            ShipmentStatus::Returned,
        ]);
    }

    /**
     * Recalculate totals from items.
     */
    public function recalculateTotals(): void
    {
        $this->update([
            'total_items' => $this->items()->sum('quantity'),
            'total_weight_kg' => $this->items()->sum(\DB::raw('quantity * COALESCE(weight_kg, 0)')),
        ]);
    }
}
