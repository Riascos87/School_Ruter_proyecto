<?php

namespace Tests\Feature;

use App\Models\RouteAssignment;
use App\Models\SchoolRoute;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'last_name' => 'Updated',
                'address' => 'Calle actualizada',
                'phone' => '3001234567',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_non_guardian_can_update_profile_without_an_address(): void
    {
        $driver = User::factory()->create([
            'role' => 'driver',
            'vehicle_capacity' => 12,
        ]);

        $this->actingAs($driver)
            ->patch('/profile', [
                'name' => $driver->name,
                'last_name' => $driver->last_name,
                'phone' => $driver->phone,
                'email' => $driver->email,
                'vehicle_capacity' => 12,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->actingAs($driver)
            ->get('/profile')
            ->assertOk()
            ->assertDontSee('name="address"', false);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'last_name' => 'Updated',
                'address' => $user->address,
                'phone' => $user->phone,
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertSame('inactive', $user->fresh()->status);
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertSame('active', $user->fresh()->status);
    }

    public function test_driver_cannot_reduce_vehicle_capacity_below_existing_route_load(): void
    {
        $driver = User::factory()->create([
            'role' => 'driver',
            'vehicle_capacity' => 5,
            'driver_license' => 'LIC-100',
            'school_transport_permit' => 'PER-100',
        ]);
        $route = SchoolRoute::create([
            'name' => 'Ruta Oriente',
            'direction' => 'outbound',
            'institution' => 'Colegio Central',
            'destination' => 'Colegio Central',
            'itinerary' => 'Parada principal',
            'departure_time' => '06:00',
            'arrival_time' => '07:00',
            'driver_id' => $driver->id,
        ]);
        $students = User::factory()->count(3)->create(['role' => 'student']);

        foreach ($students as $student) {
            RouteAssignment::create([
                'school_route_id' => $route->id,
                'student_id' => $student->id,
            ]);
        }

        $this->actingAs($driver)
            ->from('/profile')
            ->patch('/profile', [
                'name' => $driver->name,
                'last_name' => $driver->last_name,
                'address' => $driver->address,
                'phone' => $driver->phone,
                'email' => $driver->email,
                'driver_license' => $driver->driver_license,
                'school_transport_permit' => $driver->school_transport_permit,
                'vehicle_capacity' => 3,
            ])
            ->assertSessionHasErrors('vehicle_capacity');

        $this->assertSame(5, $driver->fresh()->vehicle_capacity);
    }
}
