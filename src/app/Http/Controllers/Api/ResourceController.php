<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    /**
     * List all active resources (public) with pagination
     */
    public function index(Request $request): JsonResponse
    {
        $query = Resource::where('is_active', true);

        // Filter by capacity
        if ($request->has('min_capacity')) {
            $query->where('capacity', '>=', $request->min_capacity);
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

        // Pagination
        $perPage = $request->input('per_page', 10);
        $resources = $query->paginate($perPage);

        return response()->json([
            'resources' => $resources->map(function ($resource) {
                return [
                    'id' => $resource->id,
                    'name' => $resource->name,
                    'description' => $resource->description,
                    'capacity' => $resource->capacity,
                    'floor' => $resource->floor,
                    'equipment' => $resource->equipment,
                    'average_rating' => $resource->average_rating,
                ];
            }),
            'pagination' => [
                'current_page' => $resources->currentPage(),
                'per_page' => $resources->perPage(),
                'total' => $resources->total(),
                'last_page' => $resources->lastPage(),
            ],
        ]);
    }

    /**
     * Show single resource (public)
     */
    public function show(Resource $resource): JsonResponse
    {
        if (!$resource->is_active) {
            return response()->json(['message' => 'Resource not found'], 404);
        }

        return response()->json([
            'resource' => [
                'id' => $resource->id,
                'name' => $resource->name,
                'description' => $resource->description,
                'capacity' => $resource->capacity,
                'floor' => $resource->floor,
                'equipment' => $resource->equipment,
                'average_rating' => $resource->average_rating,
            ],
        ]);
    }

    /**
     * Get resource schedule for a specific date
     */
    public function schedule(Request $request, Resource $resource): JsonResponse
    {
        $request->validate([
            'date'   => 'nullable|date',
            'view'   => 'nullable|in:day,week',
            'period' => 'nullable|in:day,week',
        ]);

        $date = $request->date ?? now()->toDateString();
        $view = $request->view ?? $request->period ?? 'day';

        $query = $resource->bookings()
            ->where('status', '!=', 'cancelled');

        if ($view === 'day') {
            $query->whereDate('start_time', $date);
        } else {
            // Week view - get from Monday to Sunday
            $startOfWeek = \Carbon\Carbon::parse($date)->startOfWeek();
            $endOfWeek = $startOfWeek->copy()->endOfWeek();
            $query->whereBetween('start_time', [$startOfWeek, $endOfWeek]);
        }

        $bookings = $query->orderBy('start_time')->get();

        return response()->json([
            'resource' => $resource->name,
            'date' => $date,
            'view' => $view,
            'bookings' => $bookings->map(function ($booking) {
                return [
                    'id' => $booking->id,
                    'start_time' => $booking->start_time,
                    'end_time' => $booking->end_time,
                    'status' => $booking->status,
                    'user' => $booking->user->name,
                ];
            }),
        ]);
    }
}