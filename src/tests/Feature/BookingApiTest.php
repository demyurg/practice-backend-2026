<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\ClassLevel;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\DanceClass;
use App\Models\DanceStyle;
use App\Models\Hall;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class BookingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_login(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'password',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'login@example.com',
            'password' => 'password',
        ]);

        $response->assertOk()->assertJsonPath('success', true)->assertJsonStructure(['data' => ['token']]);
    }

    public function test_protected_route_without_token_returns_unauthorized(): void
    {
        $this->getJson('/api/me')->assertUnauthorized();
    }

    public function test_regular_user_cannot_access_admin_endpoint(): void
    {
        $user = User::factory()->create(['role' => UserRole::USER->value]);

        $this->postJson('/api/halls', [
            'name' => 'Test hall',
            'description' => 'Desc',
            'capacity' => 10,
            'location' => '1 этаж',
        ], $this->authHeaders($user))->assertForbidden();
    }

    public function test_user_can_create_booking(): void
    {
        $user = User::factory()->create();
        $class = DanceClass::factory()->create(['capacity' => 2]);

        $this->postJson('/api/bookings', ['class_id' => $class->id], $this->authHeaders($user))
            ->assertCreated()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'class_id' => $class->id,
            'status' => BookingStatus::BOOKED->value,
        ]);
    }

    public function test_user_cannot_book_same_class_twice(): void
    {
        $user = User::factory()->create();
        $class = DanceClass::factory()->create(['capacity' => 3]);

        Booking::query()->create([
            'user_id' => $user->id,
            'class_id' => $class->id,
            'status' => BookingStatus::BOOKED->value,
        ]);

        $this->postJson('/api/bookings', ['class_id' => $class->id], $this->authHeaders($user))
            ->assertStatus(409);
    }

    public function test_booking_fails_when_capacity_is_full(): void
    {
        $class = DanceClass::factory()->create(['capacity' => 1]);
        Booking::factory()->create(['class_id' => $class->id, 'status' => BookingStatus::BOOKED->value]);

        $user = User::factory()->create();

        $this->postJson('/api/bookings', ['class_id' => $class->id], $this->authHeaders($user))
            ->assertStatus(409);
    }

    public function test_admin_cannot_create_overlapping_class_in_same_hall(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN->value]);
        $hall = Hall::factory()->create();
        $style = DanceStyle::factory()->create();

        DanceClass::factory()->create([
            'hall_id' => $hall->id,
            'dance_style_id' => $style->id,
            'class_date' => '2026-04-01',
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
        ]);

        $payload = [
            'title' => 'Конфликтный класс',
            'description' => 'Описание',
            'dance_style_id' => $style->id,
            'hall_id' => $hall->id,
            'instructor_name' => 'Иван Иванов',
            'level' => ClassLevel::BEGINNER->value,
            'class_date' => '2026-04-01',
            'start_time' => '10:30',
            'end_time' => '11:30',
            'capacity' => 10,
            'price' => 500,
        ];

        $this->postJson('/api/classes', $payload, $this->authHeaders($admin))
            ->assertStatus(409);
    }

    public function test_user_can_cancel_own_booking(): void
    {
        $user = User::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'status' => BookingStatus::BOOKED->value,
        ]);

        $this->deleteJson('/api/bookings/'.$booking->id, [], $this->authHeaders($user))
            ->assertNoContent();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => BookingStatus::CANCELLED->value,
        ]);
    }

    public function test_user_cannot_leave_review_before_class_finished(): void
    {
        $user = User::factory()->create();
        $class = DanceClass::factory()->create([
            'class_date' => now()->toDateString(),
            'start_time' => now()->addHour()->format('H:i:s'),
            'end_time' => now()->addHours(2)->format('H:i:s'),
        ]);

        Booking::factory()->create([
            'user_id' => $user->id,
            'class_id' => $class->id,
        ]);

        $this->postJson('/api/classes/'.$class->id.'/reviews', [
            'rating' => 5,
            'comment' => 'Отлично',
        ], $this->authHeaders($user))->assertStatus(422);
    }

    public function test_user_can_leave_review_after_class_finished(): void
    {
        $user = User::factory()->create();
        $class = DanceClass::factory()->create([
            'class_date' => now()->subDay()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
        ]);

        Booking::factory()->create([
            'user_id' => $user->id,
            'class_id' => $class->id,
        ]);

        $this->postJson('/api/classes/'.$class->id.'/reviews', [
            'rating' => 5,
            'comment' => 'Отличное занятие',
        ], $this->authHeaders($user))->assertCreated();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'class_id' => $class->id,
            'rating' => 5,
        ]);
    }

    private function authHeaders(User $user): array
    {
        $token = JWTAuth::fromUser($user);

        return [
            'Authorization' => 'Bearer '.$token,
        ];
    }
}

