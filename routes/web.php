<?php

use Illuminate\Support\Facades\Route;
use App\Models\Shipment;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Enums\ShipmentStatus;
use App\Enums\DriverStatus;
use App\Enums\ShipmentPriority;

Route::get('/', function () {
    // 1. Calculate dashboard stats directly from the database
    $totalShipments = Shipment::count();
    $activeDrivers = Driver::where('status', DriverStatus::OnDelivery)->count();
    $pendingDeliveries = Shipment::where('status', ShipmentStatus::Pending)->count();
    
    $deliveredCount = Shipment::where('status', ShipmentStatus::Delivered)->count();
    $onTimeRate = $totalShipments > 0 ? round(($deliveredCount / $totalShipments) * 100, 1) : 100.0;

    $stats = [
        'totalShipments' => $totalShipments,
        'activeDrivers' => $activeDrivers,
        'pendingDeliveries' => $pendingDeliveries,
        'onTimeRate' => $onTimeRate,
    ];

    // 2. Fetch drivers with vehicle and GPS telemetry data for the tracking map
    $drivers = Driver::with(['user', 'vehicle', 'latestLocation'])
        ->get()
        ->map(function ($driver) {
            $location = $driver->latestLocation;
            $statusLabel = $driver->status->getLabel();
            
            // Map statuses into strings expected by the interactive tracking map component
            $statusMap = [
                'On Delivery' => 'Active',
                'Available' => 'Idle',
                'Off Duty' => 'Off Duty',
            ];
            $mapStatus = $statusMap[$statusLabel] ?? 'Off Duty';

            return [
                'id' => 'drv-' . $driver->id,
                'name' => $driver->user->name ?? '',
                'truck' => $driver->vehicle ? ($driver->vehicle->plate_number . ' (' . $driver->vehicle->model . ')') : '-',
                'status' => $mapStatus,
                'lat' => $location?->latitude,
                'lng' => $location?->longitude,
                'speed' => $location?->speed ?? 0,
            ];
        })
        ->filter(function ($driver) {
            // Only keep drivers with valid coordinates to plot on the map
            return $driver['lat'] !== null && $driver['lng'] !== null;
        })
        ->values()
        ->toArray();

    // 3. Fetch recent shipments for the active shipments table
    $shipments = Shipment::with(['customer', 'driver.user'])
        ->latest()
        ->take(15)
        ->get()
        ->map(function ($shipment) {
            // Map enums into simplified strings expected by shipments-table.blade.php
            $displayStatus = 'Pending';
            if ($shipment->status === ShipmentStatus::Delivered) {
                $displayStatus = 'Delivered';
            } elseif (in_array($shipment->status, [ShipmentStatus::InTransit, ShipmentStatus::Arrived, ShipmentStatus::PickedUp])) {
                $displayStatus = 'In Transit';
            }

            return [
                'tracking_number' => $shipment->tracking_number,
                'customer' => $shipment->customer->name ?? '-',
                'destination' => $shipment->destination_address,
                'status' => $displayStatus,
                'priority' => ucfirst($shipment->priority->value ?? ''),
                'driver_name' => $shipment->driver->user->name ?? 'Unassigned',
            ];
        })->toArray();

    return view('dispatcher-dashboard', compact('stats', 'drivers', 'shipments'));
});
