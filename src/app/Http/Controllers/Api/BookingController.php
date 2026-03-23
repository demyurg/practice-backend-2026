<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\DomainConflictException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\StoreBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Services\BookingService;
use App\Support\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly BookingService $bookingService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        $allowedSortBy = ['created_at', 'status'];
        $allowedSortDir = ['asc', 'desc'];

        if (!in_array($sortBy, $allowedSortBy, true)) {
            $sortBy = 'created_at';
        }
        if (!in_array($sortDir, $allowedSortDir, true)) {
            $sortDir = 'desc';
        }

        $bookings = Booking::query()
            ->with(['danceClass.hall', 'danceClass.danceStyle'])
            ->orderBy($sortBy, $sortDir)
            ->paginate($request->integer('per_page', 10));

        return $this->success([
            'items' => BookingResource::collection($bookings->getCollection()),
            'pagination' => [
                'current_page' => $bookings->currentPage(),
                'last_page' => $bookings->lastPage(),
                'per_page' => $bookings->perPage(),
                'total' => $bookings->total(),
            ],
        ], 'Все бронирования.');
    }

    public function my(Request $request): JsonResponse
    {
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        $allowedSortBy = ['created_at', 'status'];
        $allowedSortDir = ['asc', 'desc'];

        if (!in_array($sortBy, $allowedSortBy, true)) {
            $sortBy = 'created_at';
        }
        if (!in_array($sortDir, $allowedSortDir, true)) {
            $sortDir = 'desc';
        }

        $bookings = Booking::query()
            ->where('user_id', $request->user()->id)
            ->with(['danceClass.hall', 'danceClass.danceStyle'])
            ->orderBy($sortBy, $sortDir)
            ->paginate($request->integer('per_page', 10));

        return $this->success([
            'items' => BookingResource::collection($bookings->getCollection()),
            'pagination' => [
                'current_page' => $bookings->currentPage(),
                'last_page' => $bookings->lastPage(),
                'per_page' => $bookings->perPage(),
                'total' => $bookings->total(),
            ],
        ], 'Мои бронирования.');
    }

    public function store(StoreBookingRequest $request): JsonResponse
    {
        try {
            $booking = $this->bookingService->create($request->user(), $request->integer('class_id'));
        } catch (DomainConflictException $exception) {
            return $this->error($exception->getMessage(), 409);
        }

        return $this->success(BookingResource::make($booking->load('danceClass')), 'Запись на занятие создана.', 201);
    }

    public function destroy(Request $request, Booking $booking): JsonResponse
    {
        try {
            $this->bookingService->cancel($booking, $request->user());
        } catch (AuthorizationException $exception) {
            return $this->error($exception->getMessage(), 403);
        }

        return response()->json(null, 204);
    }
}
