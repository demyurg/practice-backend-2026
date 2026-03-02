<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Resource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * List user's bookings
     */
    public function index(): JsonResponse
    {
        $bookings = Booking::with('resource')
            ->where('user_id', Auth::id())
            ->orderBy('start_time', 'desc')
            ->get();

        return response()->json([
            'bookings' => $bookings->map(function ($booking) {
                return [
                    'id' => $booking->id,
                    'resource' => [
                        'id' => $booking->resource->id,
                        'name' => $booking->resource->name,
                    ],
                    'start_time' => $booking->start_time,
                    'end_time' => $booking->end_time,
                    'status' => $booking->status,
                    'created_at' => $booking->created_at,
                ];
            }),
        ]);
    }

    /**
     * Create a new booking
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'resource_id' => 'required|exists:resources,id',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
        ]);

        $resource = Resource::findOrFail($validated['resource_id']);

        if (!$resource->is_active) {
            return response()->json([
                'message' => 'Resource is not available',
            ], 400);
        }

        $startTime = Carbon::parse($validated['start_time']);
        $endTime = Carbon::parse($validated['end_time']);

        // Check for overlapping bookings
        $overlapping = $this->checkOverlap($resource->id, $startTime, $endTime);

        if ($overlapping) {
            return response()->json([
                'message' => 'The resource is already booked for the selected time',
                'conflicting_booking' => $overlapping,
            ], 409);
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'resource_id' => $validated['resource_id'],
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => 'confirmed',
        ]);

        return response()->json([
            'message' => 'Booking created successfully',
            'booking' => [
                'id' => $booking->id,
                'resource_id' => $booking->resource_id,
                'start_time' => $booking->start_time,
                'end_time' => $booking->end_time,
                'status' => $booking->status,
            ],
        ], 201);
    }

    /**
     * Show single booking
     */
    public function show(Booking $booking): JsonResponse
    {
        // Users can only see their own bookings, admins can see all
        if ($booking->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'booking' => $booking->load('resource', 'user'),
        ]);
    }

    /**
     * Cancel a booking
     */
    public function destroy(Booking $booking): JsonResponse
    {
        // Users can cancel their own bookings, admins can cancel any
        if ($booking->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($booking->status === 'cancelled') {
            return response()->json(['message' => 'Booking is already cancelled'], 400);
        }

        $booking->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Booking cancelled successfully',
        ]);
    }

    /**
     * Check if there's an overlapping booking
     */
    private function checkOverlap(int $resourceId, Carbon $startTime, Carbon $endTime): ?Booking
    {
        return Booking::where('resource_id', $resourceId)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where(function ($q) use ($startTime, $endTime) {
                    // New booking starts during existing booking
                    $q->where('start_time', '<', $endTime)
                      ->where('end_time', '>', $startTime);
                });
            })
            ->select('id', 'start_time', 'end_time')
            ->first();
    }
}