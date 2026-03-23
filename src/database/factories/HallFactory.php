<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Hall>
 */
class HallFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Зал '.$this->faker->unique()->randomElement(['Альфа', 'Бета', 'Гамма', 'Дельта']),
            'description' => $this->faker->sentence(),
            'capacity' => $this->faker->numberBetween(10, 40),
            'location' => 'Студия '.fake()->city(),
        ];
    }
}

