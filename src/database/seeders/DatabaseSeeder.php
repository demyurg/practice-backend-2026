<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Resource;
use App\Models\Booking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@booking.local'],
            ['name' => 'Admin', 'password' => 'password', 'role' => 'admin']
        );

        // Create regular user
        $user = User::firstOrCreate(
            ['email' => 'user@booking.local'],
            ['name' => 'Test User', 'password' => 'password', 'role' => 'user']
        );

        // Create resources (meeting rooms)
        $rooms = [
            [
                'name' => 'Переговорная "Альфа"',
                'description' => 'Малая переговорная комната на 4 человека',
                'capacity' => 4,
                'floor' => 1,
                'equipment' => ['Доска', 'TV'],
                'is_active' => true,
            ],
            [
                'name' => 'Переговорная "Бета"',
                'description' => 'Средняя переговорная комната на 8 человек',
                'capacity' => 8,
                'floor' => 1,
                'equipment' => ['Проектор', 'Доска', 'Видеоконференция'],
                'is_active' => true,
            ],
            [
                'name' => 'Переговорная "Гамма"',
                'description' => 'Большая переговорная комната на 15 человек',
                'capacity' => 15,
                'floor' => 2,
                'equipment' => ['Проектор', 'Доска', 'Видеоконференция', 'TV'],
                'is_active' => true,
            ],
            [
                'name' => 'Переговорная "Дельта"',
                'description' => 'Переговорная комната для презентаций',
                'capacity' => 20,
                'floor' => 2,
                'equipment' => ['Проектор', 'Звуковая система', 'Видеоконференция'],
                'is_active' => true,
            ],
            [
                'name' => 'Переговорная "Эпсилон"',
                'description' => 'Переговорная на 3 этаже с видом на город',
                'capacity' => 6,
                'floor' => 3,
                'equipment' => ['TV', 'Доска'],
                'is_active' => true,
            ],
        ];

        foreach ($rooms as $room) {
            Resource::firstOrCreate(['name' => $room['name']], $room);
        }

        // Create some sample bookings (only if none exist)
        if (Booking::count() > 0) {
            return;
        }

        $resource1 = Resource::where('name', 'Переговорная "Альфа"')->first();
        $resource2 = Resource::where('name', 'Переговорная "Бета"')->first();

        // Past booking
        Booking::create([
            'user_id' => $user->id,
            'resource_id' => $resource1->id,
            'start_time' => Carbon::now()->subDays(2)->setHour(10),
            'end_time' => Carbon::now()->subDays(2)->setHour(11),
            'status' => 'completed',
        ]);

        // Future booking
        Booking::create([
            'user_id' => $user->id,
            'resource_id' => $resource2->id,
            'start_time' => Carbon::now()->addDays(2)->setHour(14),
            'end_time' => Carbon::now()->addDays(2)->setHour(15),
            'status' => 'confirmed',
        ]);

        // Another future booking
        Booking::create([
            'user_id' => $admin->id,
            'resource_id' => $resource1->id,
            'start_time' => Carbon::now()->addDays(1)->setHour(9),
            'end_time' => Carbon::now()->addDays(1)->setHour(10),
            'status' => 'confirmed',
        ]);
    }
}