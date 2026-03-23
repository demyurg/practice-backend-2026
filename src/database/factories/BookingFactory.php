<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\DanceClass;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'class_id' => DanceClass::factory(),
            'status' => BookingStatus::BOOKED->value,
        ];
    }
}

