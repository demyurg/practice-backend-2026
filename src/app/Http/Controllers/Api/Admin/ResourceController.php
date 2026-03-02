<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    /**
     * List all resources (including inactive)
     */
    public function index(): JsonResponse
    {
        $resources = Resource::all();

        return response()->json([
            'resources' => $resources->map(function ($resource) {
                return [
                    'id' => $resource->id,
                    'name' => $resource->name,
                    'description' => $resource->description,
                    'capacity' => $resource->capacity,
                    'floor' => $resource->floor,
                    'equipment' => $resource->equipment,
                    'is_active' => $resource->is_active,
                    'average_rating' => $resource->average_rating,
                ];
            }),
        ]);
    }

    /**
     * Store a new resource
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
            'floor' => 'required|integer|min:1',
            'equipment' => 'nullable|array',
            'equipment.*' => 'string',
            'is_active' => 'nullable|boolean',
        ]);

        $resource = Resource::create($validated);

        return response()->json([
            'message' => 'Resource created successfully',
            'resource' => $resource,
        ], 201);
    }

    /**
     * Show single resource
     */
    public function show(Resource $resource): JsonResponse
    {
        return response()->json([
            'resource' => $resource,
        ]);
    }

    /**
     * Update a resource
     */
    public function update(Request $request, Resource $resource): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'capacity' => 'sometimes|integer|min:1',
            'floor' => 'sometimes|integer|min:1',
            'equipment' => 'nullable|array',
            'equipment.*' => 'string',
            'is_active' => 'nullable|boolean',
        ]);

        $resource->update($validated);

        return response()->json([
            'message' => 'Resource updated successfully',
            'resource' => $resource,
        ]);
    }

    /**
     * Delete a resource
     */
    public function destroy(Resource $resource): JsonResponse
    {
        // Check if there are active bookings
        $activeBookings = $resource->bookings()
            ->where('status', 'confirmed')
            ->where('start_time', '>', now())
            ->count();

        if ($activeBookings > 0) {
            return response()->json([
                'message' => 'Cannot delete resource with active bookings',
            ], 400);
        }

        $resource->delete();

        return response()->json([
            'message' => 'Resource deleted successfully',
        ]);
    }
}