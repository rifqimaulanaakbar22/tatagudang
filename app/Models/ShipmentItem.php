<?php

namespace App\Models;

use App\Enums\ItemUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id',
        'name',
        'description',
        'quantity',
        'weight_kg',
        'unit',
    ];

    protected function casts(): array
    {
        return [
            'unit' => ItemUnit::class,
            'quantity' => 'integer',
            'weight_kg' => 'decimal:2',
        ];
    }

    /**
     * Get the shipment this item belongs to.
     */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    /**
     * Get total weight for this item line (qty × weight).
     */
    public function getTotalWeightAttribute(): float
    {
        return $this->quantity * ($this->weight_kg ?? 0);
    }
}
