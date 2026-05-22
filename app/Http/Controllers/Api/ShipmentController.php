<?php

namespace App\Http\Controllers\Api;

use App\Enums\ShipmentStatus;
use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\ShipmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ShipmentController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService,
    ) {}

    /**
     * List shipments assigned to the authenticated driver.
     */
    public function index(Request $request): JsonResponse
    {
        $driver = $request->user()->driver;

        if (!$driver) {
            return response()->json([
                'success' => false,
                'message' => 'Driver profile not found.',
            ], 404);
        }

        $query = Shipment::where('driver_id', $driver->id)
            ->with(['customer', 'items']);

        // Filter by status
        if ($request->has('status')) {
            $status = ShipmentStatus::tryFrom($request->status);
            if ($status) {
                $query->where('status', $status);
            }
        }

        // Filter by date
        if ($request->has('date')) {
            $query->whereDate('scheduled_date', $request->date);
        }

        // Default: show today's and active shipments
        if (!$request->has('status') && !$request->has('date') && !$request->has('all')) {
            $query->where(function ($q) {
                $q->whereDate('scheduled_date', today())
                  ->orWhereIn('status', [
                      ShipmentStatus::Assigned,
                      ShipmentStatus::PickedUp,
                      ShipmentStatus::InTransit,
                      ShipmentStatus::Arrived,
                  ]);
            });
        }

        $shipments = $query->orderBy('scheduled_date', 'asc')
                          ->orderBy('priority', 'desc')
                          ->get();

        return response()->json([
            'success' => true,
            'data' => $shipments->map(fn (Shipment $s) => [
                'id' => $s->id,
                'tracking_number' => $s->tracking_number,
                'status' => $s->status->value,
                'status_label' => $s->status->getLabel(),
                'priority' => $s->priority->value,
                'priority_label' => $s->priority->getLabel(),
                'customer' => [
                    'id' => $s->customer->id,
                    'name' => $s->customer->name,
                    'phone' => $s->customer->phone,
                    'address' => $s->customer->address,
                    'latitude' => $s->customer->latitude,
                    'longitude' => $s->customer->longitude,
                ],
                'origin_address' => $s->origin_address,
                'destination_address' => $s->destination_address,
                'destination_latitude' => $s->destination_latitude,
                'destination_longitude' => $s->destination_longitude,
                'scheduled_date' => $s->scheduled_date?->format('Y-m-d'),
                'total_items' => $s->total_items,
                'total_weight_kg' => $s->total_weight_kg,
                'notes' => $s->notes,
            ]),
        ]);
    }

    /**
     * Get shipment detail with items and tracking history.
     */
    public function show(Request $request, Shipment $shipment): JsonResponse
    {
        $driver = $request->user()->driver;

        if (!$driver || $shipment->driver_id !== $driver->id) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found or not assigned to you.',
            ], 403);
        }

        $shipment->load(['customer', 'items', 'trackingHistories', 'deliveryProofs']);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $shipment->id,
                'tracking_number' => $shipment->tracking_number,
                'status' => $shipment->status->value,
                'status_label' => $shipment->status->getLabel(),
                'priority' => $shipment->priority->value,
                'customer' => [
                    'id' => $shipment->customer->id,
                    'name' => $shipment->customer->name,
                    'phone' => $shipment->customer->phone,
                    'email' => $shipment->customer->email,
                    'address' => $shipment->customer->address,
                    'city' => $shipment->customer->city,
                    'latitude' => $shipment->customer->latitude,
                    'longitude' => $shipment->customer->longitude,
                    'contact_person' => $shipment->customer->contact_person,
                ],
                'origin_address' => $shipment->origin_address,
                'origin_latitude' => $shipment->origin_latitude,
                'origin_longitude' => $shipment->origin_longitude,
                'destination_address' => $shipment->destination_address,
                'destination_latitude' => $shipment->destination_latitude,
                'destination_longitude' => $shipment->destination_longitude,
                'scheduled_date' => $shipment->scheduled_date?->format('Y-m-d'),
                'picked_up_at' => $shipment->picked_up_at?->toIso8601String(),
                'delivered_at' => $shipment->delivered_at?->toIso8601String(),
                'total_items' => $shipment->total_items,
                'total_weight_kg' => $shipment->total_weight_kg,
                'notes' => $shipment->notes,
                'items' => $shipment->items->map(fn ($item) => [
                    'id' => $item->id,
                    'name' => $item->name,
                    'description' => $item->description,
                    'quantity' => $item->quantity,
                    'weight_kg' => $item->weight_kg,
                    'unit' => $item->unit->value,
                ]),
                'tracking_history' => $shipment->trackingHistories->map(fn ($h) => [
                    'status' => $h->status->value,
                    'status_label' => $h->status->getLabel(),
                    'description' => $h->description,
                    'location_name' => $h->location_name,
                    'latitude' => $h->latitude,
                    'longitude' => $h->longitude,
                    'created_at' => $h->created_at->toIso8601String(),
                ]),
                'delivery_proofs' => $shipment->deliveryProofs->map(fn ($p) => [
                    'id' => $p->id,
                    'type' => $p->type->value,
                    'file_url' => Storage::url($p->file_path),
                    'recipient_name' => $p->recipient_name,
                    'notes' => $p->notes,
                    'recorded_at' => $p->recorded_at?->toIso8601String(),
                ]),
            ],
        ]);
    }

    /**
     * Update shipment status (from driver app).
     */
    public function updateStatus(Request $request, Shipment $shipment): JsonResponse
    {
        $driver = $request->user()->driver;

        if (!$driver || $shipment->driver_id !== $driver->id) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found or not assigned to you.',
            ], 403);
        }

        $request->validate([
            'status' => 'required|string',
            'description' => 'nullable|string|max:500',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'location_name' => 'nullable|string|max:255',
            'failure_reason' => 'nullable|string|max:500',
        ]);

        $newStatus = ShipmentStatus::tryFrom($request->status);
        if (!$newStatus) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid status value.',
            ], 422);
        }

        try {
            $shipment = $this->shipmentService->updateStatus(
                shipment: $shipment,
                newStatus: $newStatus,
                description: $request->description,
                latitude: $request->latitude,
                longitude: $request->longitude,
                locationName: $request->location_name,
                failureReason: $request->failure_reason,
            );

            return response()->json([
                'success' => true,
                'message' => "Status updated to {$newStatus->getLabel()}",
                'data' => [
                    'id' => $shipment->id,
                    'status' => $shipment->status->value,
                    'status_label' => $shipment->status->getLabel(),
                ],
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Upload delivery proof (photo/signature).
     */
    public function uploadProof(Request $request, Shipment $shipment): JsonResponse
    {
        $driver = $request->user()->driver;

        if (!$driver || $shipment->driver_id !== $driver->id) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found or not assigned to you.',
            ], 403);
        }

        $request->validate([
            'type' => 'required|in:signature,photo',
            'file' => 'required|file|mimes:jpg,jpeg,png,webp|max:5120', // 5MB max
            'recipient_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        $path = $request->file('file')->store(
            "delivery-proofs/{$shipment->id}",
            'public'
        );

        $proof = $shipment->deliveryProofs()->create([
            'type' => $request->type,
            'file_path' => $path,
            'recipient_name' => $request->recipient_name,
            'notes' => $request->notes,
            'recorded_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Delivery proof uploaded successfully',
            'data' => [
                'id' => $proof->id,
                'type' => $proof->type->value,
                'file_url' => Storage::url($proof->file_path),
                'recipient_name' => $proof->recipient_name,
            ],
        ]);
    }
}
