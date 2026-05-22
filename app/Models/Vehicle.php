<?php

namespace App\Models;

use App\Enums\VehicleStatus;
use App\Enums\VehicleType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'plate_number',
        'type',
        'brand',
        'model',
        'year',
        'capacity_kg',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => VehicleType::class,
            'status' => VehicleStatus::class,
            'capacity_kg' => 'decimal:2',
            'year' => 'integer',
        ];
    }

    /**
     * Get the driver currently assigned to this vehicle.
     */
    public function driver(): HasOne
    {
        return $this->hasOne(Driver::class);
    }

    /**
     * Scope: only available vehicles.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', VehicleStatus::Available);
    }

    /**
     * Get display name: plate number + type.
     */
    public function getDisplayNameAttribute(): string
    {
        return "{$this->plate_number} ({$this->type->getLabel()})";
    }
}
