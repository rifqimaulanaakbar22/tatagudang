<?php

namespace App\Observers;

use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use App\Models\TrackingHistory;

class ShipmentObserver
{
    /**
     * Handle the Shipment "created" event.
     */
    public function created(Shipment $shipment): void
    {
        // Log the initial status
        TrackingHistory::create([
            'shipment_id' => $shipment->id,
            'status' => $shipment->status ?? ShipmentStatus::Pending,
            'description' => 'Shipment created',
            'recorded_by' => auth()->id(),
        ]);
    }
}
