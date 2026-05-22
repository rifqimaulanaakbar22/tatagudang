<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RouteStop extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_id',
        'customer_id',
        'stop_order',
        'address',
        'latitude',
        'longitude',
        'estimated_arrival_minutes',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'stop_order' => 'integer',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'estimated_arrival_minutes' => 'integer',
        ];
    }

    /**
     * Get the route this stop belongs to.
     */
    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    /**
     * Get the customer at this stop.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
