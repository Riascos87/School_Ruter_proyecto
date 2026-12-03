<?php

namespace Tests\Feature;

use App\Models\SchoolRoute;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouteLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_driver_and_monitor_can_only_have_one_route_per_direction(): void
    {
        $administrator = User::factory()->create(['role' => 'administrator']);
        $driver = User::factory()->create([
            'role' => 'driver',
            'vehicle_capacity' => 4,
        ]);
        $otherDriver = User::factory()->create([
            'role' => 'driver',
            'vehicle_capacity' => 4,
        ]);
        $monitor = User::factory()->create(['role' => 'monitor']);
        $otherMonitor = User::factory()->create(['role' => 'monitor']);

        $this->actingAs($administrator)
            ->post(route('routes.store'), $this->routeData('Ida', 'outbound', $driver, $monitor))
            ->assertRedirect(route('routes.index'));

        $this->actingAs($administrator)
            ->post(route('routes.store'), $this->routeData('Regreso', 'return', $driver, $monitor))
            ->assertRedirect(route('routes.index'));

        $this->actingAs($administrator)
            ->from(route('routes.create'))
            ->post(route('routes.store'), $this->routeData('Ida duplicada conductor', 'outbound', $driver, $otherMonitor))
            ->assertSessionHasErrors('driver_id');

        $this->actingAs($administrator)
            ->from(route('routes.create'))
            ->post(route('routes.store'), $this->routeData('Ida duplicada monitor', 'outbound', $otherDriver, $monitor))
            ->assertSessionHasErrors('monitor_id');

        $this->assertDatabaseCount('school_routes', 2);
    }

    private function routeData(string $name, string $direction, User $driver, User $monitor): array
    {
        return [
            'name' => $name,
            'direction' => $direction,
            'institution' => 'Colegio Central',
            'destination' => 'Colegio Central',
            'itinerary' => 'Parada principal',
            'departure_time' => '06:00',
            'arrival_time' => '07:00',
            'driver_id' => $driver->id,
            'monitor_id' => $monitor->id,
        ];
    }
}
