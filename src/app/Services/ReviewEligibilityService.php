<?php

namespace App\Services;

use App\Models\DanceClass;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ReviewEligibilityService
{
    public function validate(User $user, DanceClass $class): void
    {
        $hasBooking = $class->bookings()->where('user_id', $user->id)->exists();

        if (!$hasBooking) {
            Log::warning('Отклонено создание отзыва без бронирования', [
                'user_id' => $user->id,
                'class_id' => $class->id,
                'reason' => 'no_booking',
            ]);
            throw ValidationException::withMessages([
                'class_id' => ['Оставлять отзыв можно только на занятие, на которое пользователь был записан.'],
            ]);
        }

        $classEndDateTime = Carbon::parse($class->class_date->format('Y-m-d').' '.$class->end_time);

        if ($classEndDateTime->isFuture()) {
            Log::warning('Отклонено создание отзыва до завершения занятия', [
                'user_id' => $user->id,
                'class_id' => $class->id,
                'reason' => 'class_not_finished',
            ]);
            throw ValidationException::withMessages([
                'class_id' => ['Отзыв можно оставить только после завершения занятия.'],
            ]);
        }

        $alreadyReviewed = Review::query()
            ->where('user_id', $user->id)
            ->where('class_id', $class->id)
            ->exists();

        if ($alreadyReviewed) {
            Log::warning('Отклонено повторное создание отзыва', [
                'user_id' => $user->id,
                'class_id' => $class->id,
                'reason' => 'duplicate_review',
            ]);
            throw ValidationException::withMessages([
                'class_id' => ['Отзыв на это занятие уже оставлен этим пользователем.'],
            ]);
        }
    }
}
