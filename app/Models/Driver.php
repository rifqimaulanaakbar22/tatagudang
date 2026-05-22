<?php

namespace App\Models;

use App\Enums\DriverStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vehicle_id',
        'phone',
        'license_number',
        'license_expiry',
        'status',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'status' => DriverStatus::class,
            'license_expiry' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the user account for this driver.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the vehicle assigned to this driver.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get all shipments assigned to this driver.
     */
    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    /**
     * Get GPS location history for this driver.
     */
    public function locations(): HasMany
    {
        return $this->hasMany(DriverLocation::class);
    }

    /**
     * Get the driver's latest known location.
     */
    public function latestLocation()
    {
        return $this->hasOne(DriverLocation::class)->latestOfMany('recorded_at');
    }

    /**
     * Scope: only available drivers.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', DriverStatus::Available)
                     ->where('is_active', true);
    }

    /**
     * Scope: only active drivers.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get active (in-progress) shipments count.
     */
    public function getActiveShipmentsCountAttribute(): int
    {
        return $this->shipments()
            ->whereNotIn('status', ['delivered', 'failed', 'returned'])
            ->count();
    }

    /**
     * Get driver's display name from user.
     */
    public function getNameAttribute(): string
    {
        return $this->user->name ?? 'Unknown';
    }
}
