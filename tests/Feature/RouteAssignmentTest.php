<?php

namespace Tests\Feature;

use App\Models\RouteAssignment;
use App\Models\SchoolRoute;
use App\Models\TransportRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouteAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_route_assignment_respects_total_vehicle_capacity(): void
    {
        $administrator = User::factory()->create(['role' => 'administrator']);
        $driver = User::factory()->create([
            'role' => 'driver',
            'vehicle_capacity' => 3,
        ]);
        $route = SchoolRoute::create([
            'name' => 'Ruta Sur',
            'direction' => 'outbound',
            'institution' => 'Colegio Central',
            'destination' => 'Colegio Central',
            'itinerary' => 'Parada principal',
            'departure_time' => '06:00',
            'arrival_time' => '07:00',
            'driver_id' => $driver->id,
        ]);
        $students = User::factory()->count(3)->create(['role' => 'student']);

        foreach ($students->take(2) as $student) {
            RouteAssignment::create([
                'school_route_id' => $route->id,
                'student_id' => $student->id,
            ]);
        }

        $this->actingAs($administrator)
            ->from('/assignments')
            ->post('/assignments', [
                'school_route_id' => $route->id,
                'student_id' => $students[2]->id,
            ])
            ->assertSessionHasErrors('school_route_id');

        $this->assertDatabaseCount('route_assignments', 2);
    }

    public function test_monitor_assignment_cannot_use_an_existing_student_seat(): void
    {
        $administrator = User::factory()->create(['role' => 'administrator']);
        $driver = User::factory()->create([
            'role' => 'driver',
            'vehicle_capacity' => 3,
        ]);
        $monitor = User::factory()->create(['role' => 'monitor']);
        $route = SchoolRoute::create([
            'name' => 'Ruta Centro',
            'direction' => 'outbound',
            'institution' => 'Colegio Central',
            'destination' => 'Colegio Central',
            'itinerary' => 'Parada principal',
            'departure_time' => '06:00',
            'arrival_time' => '07:00',
            'driver_id' => $driver->id,
        ]);
        $students = User::factory()->count(2)->create(['role' => 'student']);

        foreach ($students as $student) {
            RouteAssignment::create([
                'school_route_id' => $route->id,
                'student_id' => $student->id,
            ]);
        }

        $this->actingAs($monitor)
            ->post('/requests', [
                'type' => 'monitor_driver',
                'school_route_id' => $route->id,
                'reason' => 'Solicitud de asignación',
                'note' => 'Solicito ser asignado a esta ruta escolar.',
            ])
            ->assertSessionHasNoErrors();

        $transportRequest = TransportRequest::query()->where('requester_id', $monitor->id)->firstOrFail();

        $this->actingAs($administrator)
            ->from('/requests')
            ->patch(route('requests.review', $transportRequest), [
                'status' => 'approved',
            ])
            ->assertSessionHasErrors('status');

        $this->assertNull($route->fresh()->monitor_id);
    }
}
