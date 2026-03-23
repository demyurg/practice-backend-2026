<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Review\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\DanceClass;
use App\Models\Review;
use App\Services\ReviewEligibilityService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly ReviewEligibilityService $eligibilityService)
    {
    }

    public function index(DanceClass $class): JsonResponse
    {
        $reviews = $class->reviews()->with('user')->latest()->get();

        return $this->success(ReviewResource::collection($reviews), 'Отзывы по занятию.');
    }

    public function store(StoreReviewRequest $request, DanceClass $class): JsonResponse
    {
        try {
            $this->eligibilityService->validate($request->user(), $class);
        } catch (ValidationException $exception) {
            return $this->error('Невозможно оставить отзыв.', 422, $exception->errors());
        }

        $review = Review::query()->create([
            'user_id' => $request->user()->id,
            'class_id' => $class->id,
            ...$request->validated(),
        ]);

        return $this->success(ReviewResource::make($review->load('user')), 'Отзыв добавлен.', 201);
    }
}

