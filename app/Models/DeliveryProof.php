<?php

namespace App\Models;

use App\Enums\DeliveryProofType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryProof extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id',
        'type',
        'file_path',
        'recipient_name',
        'notes',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => DeliveryProofType::class,
            'recorded_at' => 'datetime',
        ];
    }

    /**
     * Get the shipment this proof belongs to.
     */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
