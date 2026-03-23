<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Exceptions\DomainConflictException;
use App\Models\Booking;
use App\Models\DanceClass;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookingService
{
    public function create(User $user, int $classId): Booking
    {
        return DB::transaction(function () use ($user, $classId) {
            $class = DanceClass::query()->lockForUpdate()->findOrFail($classId);

            $alreadyBooked = Booking::query()
                ->where('user_id', $user->id)
                ->where('class_id', $class->id)
                ->exists();

            if ($alreadyBooked) {
                Log::warning('Отклонена повторная запись на занятие', [
                    'user_id' => $user->id,
                    'class_id' => $class->id,
                    'reason' => 'duplicate_booking',
                ]);
                throw new DomainConflictException('Нельзя записаться на одно и то же занятие дважды.');
            }

            $bookedCount = Booking::query()
                ->where('class_id', $class->id)
                ->where('status', BookingStatus::BOOKED->value)
                ->count();

            if ($bookedCount >= $class->capacity) {
                Log::warning('Отклонена запись на занятие из-за отсутствия мест', [
                    'user_id' => $user->id,
                    'class_id' => $class->id,
                    'reason' => 'capacity_reached',
                ]);
                throw new DomainConflictException('Свободные места на занятие закончились.');
            }

            $booking = Booking::query()->create([
                'user_id' => $user->id,
                'class_id' => $class->id,
                'status' => BookingStatus::BOOKED,
            ]);

            Log::info('Создано бронирование', [
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'class_id' => $class->id,
            ]);

            return $booking;
        });
    }

    public function cancel(Booking $booking, User $actor): void
    {
        $isOwner = $booking->user_id === $actor->id;

        if (!$actor->isAdmin() && !$isOwner) {
            Log::warning('Отклонена отмена чужого бронирования', [
                'booking_id' => $booking->id,
                'actor_id' => $actor->id,
                'reason' => 'forbidden_cancel',
            ]);
            throw new AuthorizationException('Вы не можете отменить это бронирование.');
        }

        $booking->update(['status' => BookingStatus::CANCELLED]);

        Log::info('Бронирование отменено', [
            'booking_id' => $booking->id,
            'actor_id' => $actor->id,
            'is_admin' => $actor->isAdmin(),
        ]);
    }
}
