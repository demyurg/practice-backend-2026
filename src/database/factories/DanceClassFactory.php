<?php

namespace Database\Factories;

use App\Enums\ClassLevel;
use App\Models\DanceStyle;
use App\Models\Hall;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\DanceClass>
 */
class DanceClassFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->time('H:i:s');
        $end = date('H:i:s', strtotime($start.' +1 hour'));

        return [
            'title' => fake()->randomElement(['Утренний класс', 'Вечерний класс', 'Интенсив']) . ' ' . fake()->word(),
            'description' => fake()->sentence(),
            'dance_style_id' => DanceStyle::factory(),
            'hall_id' => Hall::factory(),
            'instructor_name' => fake()->name(),
            'level' => fake()->randomElement(array_column(ClassLevel::cases(), 'value')),
            'class_date' => fake()->dateTimeBetween('-1 week', '+2 weeks')->format('Y-m-d'),
            'start_time' => $start,
            'end_time' => $end,
            'capacity' => fake()->numberBetween(8, 30),
            'price' => fake()->randomFloat(2, 500, 3000),
        ];
    }
}

