<?php

namespace Database\Seeders;

use App\Models\DanceStyle;
use Illuminate\Database\Seeder;

class DanceStyleSeeder extends Seeder
{
    public function run(): void
    {
        $styles = [
            ['name' => 'Hip-Hop', 'description' => 'Современная уличная хореография.'],
            ['name' => 'Bachata', 'description' => 'Парный латиноамериканский танец.'],
            ['name' => 'Contemporary', 'description' => 'Современная пластика и импровизация.'],
            ['name' => 'Salsa', 'description' => 'Динамичный парный социальный танец.'],
        ];

        foreach ($styles as $style) {
            DanceStyle::query()->updateOrCreate(['name' => $style['name']], $style);
        }
    }
}

