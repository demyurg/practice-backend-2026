<?php

namespace Database\Seeders;

use App\Models\Hall;
use Illuminate\Database\Seeder;

class HallSeeder extends Seeder
{
    public function run(): void
    {
        $halls = [
            ['name' => 'Зал Ритм', 'description' => 'Большой светлый зал с зеркалами.', 'capacity' => 25, 'location' => '1 этаж'],
            ['name' => 'Зал Грация', 'description' => 'Средний зал для парных направлений.', 'capacity' => 18, 'location' => '2 этаж'],
            ['name' => 'Зал Импульс', 'description' => 'Зал для интенсивов и мастер-классов.', 'capacity' => 30, 'location' => '1 этаж'],
        ];

        foreach ($halls as $hall) {
            Hall::query()->updateOrCreate(['name' => $hall['name']], $hall);
        }
    }
}

