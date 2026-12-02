<?php namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AppointmentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.role', 'user')
            ->assertJsonStructure([
                'user',
                'token',
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'student@example.com',
            'role' => 'user',
        ]);
    }

    public function test_user_can_login(): void
    {
        User::create([
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'student@example.com',
            'password' => 'password123',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'user',
                'token',
            ]);
    }

    public function test_invalid_login_is_rejected(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'wrong@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertUnprocessable();
    }

    public function test_appointments_require_authentication(): void
    {
        $this->getJson('/api/appointments')
            ->assertUnauthorized();
    }

    public function test_user_can_create_appointment(): void
    {
        $user = User::create([
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/appointments', [
            'name' => 'Test Student',
            'service' => 'Consultation',
            'destination' => 'Human Development Center',
            'appointment_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
            'reminder_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.status', 'scheduled')
            ->assertJsonPath('data.user_id', $user->id);

        $this->assertDatabaseHas('appointments', [
            'user_id' => $user->id,
            'status' => 'scheduled',
        ]);

        $this->assertDatabaseHas('reminder_logs', [
            'event' => 'appointment_created',
        ]);
    }

    public function test_invalid_appointment_data_is_rejected(): void
    {
        $user = User::create([
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/appointments', [
            'name' => '',
            'service' => '',
            'destination' => '',
            'appointment_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'reminder_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
        ]);

        $response->assertUnprocessable();
    }

    public function test_user_can_reschedule_appointment(): void
    {
        $user = User::create([
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        Sanctum::actingAs($user);

        $appointment = Appointment::create([
            'user_id' => $user->id,
            'name' => 'Test Student',
            'service' => 'Consultation',
            'destination' => 'Human Development Center',
            'appointment_at' => now()->addDays(3),
            'reminder_at' => now()->addDays(2),
            'status' => 'scheduled',
            'attempts' => 0,
            'max_attempts' => 3,
            'simulation_mode' => 'success',
            'next_attempt_at' => now()->addDays(2),
        ]);

        $response = $this->postJson(
            "/api/appointments/{$appointment->id}/schedule",
            [
                'appointment_at' => now()->addDays(5)->format('Y-m-d H:i:s'),
                'reminder_at' => now()->addDays(4)->format('Y-m-d H:i:s'),
            ]
        );

        $response->assertOk()
            ->assertJsonPath('data.status', 'scheduled');

        $this->assertDatabaseHas('reminder_logs', [
            'appointment_id' => $appointment->id,
            'event' => 'appointment_rescheduled',
        ]);
    }

    public function test_user_can_cancel_appointment(): void
    {
        $user = User::create([
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        Sanctum::actingAs($user);

        $appointment = Appointment::create([
            'user_id' => $user->id,
            'name' => 'Test Student',
            'service' => 'Consultation',
            'destination' => 'Human Development Center',
            'appointment_at' => now()->addDays(3),
            'reminder_at' => now()->addDays(2),
            'status' => 'scheduled',
            'attempts' => 0,
            'max_attempts' => 3,
            'simulation_mode' => 'success',
            'next_attempt_at' => now()->addDays(2),
        ]);

        $response = $this->postJson(
            "/api/appointments/{$appointment->id}/cancel"
        );

        $response->assertOk()
            ->assertJsonPath('data.status', 'cancelled');

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'cancelled',
            'next_attempt_at' => null,
        ]);
    }

    public function test_user_cannot_access_another_users_appointment(): void
    {
        $owner = User::create([
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $otherUser = User::create([
            'name' => 'Other User',
            'email' => 'other@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $appointment = Appointment::create([
            'user_id' => $owner->id,
            'name' => 'Owner',
            'service' => 'Consultation',
            'destination' => 'Human Development Center',
            'appointment_at' => now()->addDays(3),
            'reminder_at' => now()->addDays(2),
            'status' => 'scheduled',
            'attempts' => 0,
            'max_attempts' => 3,
            'simulation_mode' => 'success',
            'next_attempt_at' => now()->addDays(2),
        ]);

        Sanctum::actingAs($otherUser);

        $this->getJson("/api/appointments/{$appointment->id}")
            ->assertForbidden();
    }

    public function test_regular_user_cannot_resolve_manual_review(): void
    {
        $user = User::create([
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'password' => 'password123',
            'role' => 'user',
        ]);

        $appointment = Appointment::create([
            'user_id' => $user->id,
            'name' => 'Test Student',
            'service' => 'Consultation',
            'destination' => 'Human Development Center',
            'appointment_at' => now()->addDays(3),
            'reminder_at' => now()->addDays(2),
            'status' => 'manual_review',
            'attempts' => 1,
            'max_attempts' => 3,
            'simulation_mode' => 'permanent',
            'next_attempt_at' => null,
        ]);

        Sanctum::actingAs($user);

        $this->postJson(
            "/api/appointments/{$appointment->id}/resolve-review",
            [
                'resolution' => 'Reviewed and approved for another reminder attempt.',
            ]
        )->assertForbidden();
    }
}

