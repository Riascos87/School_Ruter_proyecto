<?php

namespace Tests\Feature;

use App\Models\RouteAssignment;
use App\Models\SchoolRoute;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_attendance_submission_must_include_every_assigned_student(): void
    {
        $administrator = User::factory()->create(['role' => 'administrator']);
        $monitor = User::factory()->create(['role' => 'monitor']);
        $driver = User::factory()->create([
            'role' => 'driver',
            'vehicle_capacity' => 4,
        ]);
        $route = SchoolRoute::create([
            'name' => 'Ruta Norte',
            'direction' => 'outbound',
            'institution' => 'Colegio Central',
            'destination' => 'Colegio Central',
            'itinerary' => 'Parada principal',
            'departure_time' => '06:00',
            'arrival_time' => '07:00',
            'driver_id' => $driver->id,
            'monitor_id' => $monitor->id,
        ]);
        $students = User::factory()->count(2)->create(['role' => 'student']);

        foreach ($students as $student) {
            RouteAssignment::create([
                'school_route_id' => $route->id,
                'student_id' => $student->id,
            ]);
        }

        $this->actingAs($monitor)
            ->from('/attendance')
            ->post('/attendance', [
                'school_route_id' => $route->id,
                'attendance_date' => '2026-12-02',
                'attendances' => [
                    $students[0]->id => ['student_id' => $students[0]->id, 'status' => 'present'],
                ],
            ])
            ->assertSessionHasErrors('attendances');

        $this->assertDatabaseCount('attendances', 0);

        $this->actingAs($monitor)
            ->post('/attendance', [
                'school_route_id' => $route->id,
                'attendance_date' => '2026-12-02',
                'attendances' => [
                    $students[0]->id => ['student_id' => $students[0]->id, 'status' => 'present'],
                    $students[1]->id => ['student_id' => $students[1]->id, 'status' => 'justified'],
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('attendances', 2);
        $this->assertDatabaseHas('attendances', [
            'school_route_id' => $route->id,
            'student_id' => $students[0]->id,
            'recorded_by' => $monitor->id,
        ]);

        $this->actingAs($administrator)
            ->get('/attendance?route_id='.$route->id.'&attendance_date=2026-12-02')
            ->assertOk()
            ->assertSee('Consulta la asistencia registrada por el monitor.')
            ->assertSee('Presente')
            ->assertDontSee('name="attendances[', false);

        $this->actingAs($administrator)
            ->post('/attendance', [
                'school_route_id' => $route->id,
                'attendance_date' => '2026-12-02',
                'attendances' => [
                    $students[0]->id => ['student_id' => $students[0]->id, 'status' => 'absent'],
                    $students[1]->id => ['student_id' => $students[1]->id, 'status' => 'absent'],
                ],
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('attendances', 2);
    }
}
