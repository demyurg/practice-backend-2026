<?php

namespace Database\Seeders;

use App\Enums\ClassLevel;
use App\Models\DanceClass;
use App\Models\DanceStyle;
use App\Models\Hall;
use Illuminate\Database\Seeder;

class DanceClassSeeder extends Seeder
{
    public function run(): void
    {
        $hall = Hall::query()->first();
        $style = DanceStyle::query()->first();

        if (!$hall || !$style) {
            return;
        }

        $classes = [
            [
                'title' => 'Hip-Hop Beginner',
                'description' => 'Базовые движения и ритм.',
                'dance_style_id' => $style->id,
                'hall_id' => $hall->id,
                'instructor_name' => 'Анна Петрова',
                'level' => ClassLevel::BEGINNER->value,
                'class_date' => now()->addDays(1)->toDateString(),
                'start_time' => '18:00',
                'end_time' => '19:00',
                'capacity' => 15,
                'price' => 700,
            ],
            [
                'title' => 'Bachata Intermediate',
                'description' => 'Связки для социального танца.',
                'dance_style_id' => DanceStyle::query()->where('name', 'Bachata')->value('id') ?? $style->id,
                'hall_id' => Hall::query()->skip(1)->value('id') ?? $hall->id,
                'instructor_name' => 'Игорь Соколов',
                'level' => ClassLevel::INTERMEDIATE->value,
                'class_date' => now()->addDays(2)->toDateString(),
                'start_time' => '19:30',
                'end_time' => '20:30',
                'capacity' => 18,
                'price' => 900,
            ],
        ];

        foreach ($classes as $class) {
            DanceClass::query()->updateOrCreate(
                [
                    'title' => $class['title'],
                    'class_date' => $class['class_date'],
                    'start_time' => $class['start_time'],
                ],
                $class
            );
        }
    }
}

