<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SearchController extends Controller
{
    /**
     * Search for available resources
     */
    public function available(Request $request): JsonResponse
    {
        $request->validate([
            'start_time' => 'required|date',
            'end_time'   => 'required|date|after:start_time',
            'capacity'   => 'nullable|integer|min:1',
            'floor'      => 'nullable|integer',
            'equipment'  => 'nullable|string',
        ]);

        $startTime = Carbon::parse($request->start_time);
        $endTime   = Carbon::parse($request->end_time);

        // Get all active resources
        $query = Resource::where('is_active', true);

        // Filter by capacity
        if ($request->has('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }

        // Filter by floor
        if ($request->has('floor')) {
            $query->where('floor', $request->floor);
        }

        // Filter by equipment
        if ($request->has('equipment')) {
            $equipment = explode(',', $request->equipment);
            foreach ($equipment as $item) {
                $query->whereJsonContains('equipment', trim($item));
            }
        }

        $resources = $query->get();

        // Filter out resources that have bookings overlapping with requested time
        $availableResources = $resources->filter(function ($resource) use ($startTime, $endTime) {
            $hasOverlap = Booking::where('resource_id', $resource->id)
                ->where('status', '!=', 'cancelled')
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->where(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<', $endTime)
                          ->where('end_time', '>', $startTime);
                    });
                })
                ->exists();

            return !$hasOverlap;
        });

        return response()->json([
            'start_time' => $startTime->toIso8601String(),
            'end_time'   => $endTime->toIso8601String(),
            'available_resources' => $availableResources->values()->map(function ($resource) {
                return [
                    'id' => $resource->id,
                    'name' => $resource->name,
                    'capacity' => $resource->capacity,
                    'floor' => $resource->floor,
                    'equipment' => $resource->equipment,
                ];
            }),
        ]);
    }
}