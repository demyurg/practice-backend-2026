<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\DanceStyle>
 */
class DanceStyleFactory extends Factory
{
    public function definition(): array
    {
        $style = $this->faker->unique()->randomElement(['Salsa', 'Hip-Hop', 'Bachata', 'Contemporary', 'Jazz Funk']);

        return [
            'name' => $style,
            'description' => 'Занятия по направлению '.$style,
        ];
    }
}

