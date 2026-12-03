<?php

namespace Tests\Feature;

use App\Models\AbsenceNotice;
use App\Models\SchoolRoute;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AbsenceNoticeAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_assigned_monitor_and_administrator_can_view_guardian_absence_notices(): void
    {
        $guardian = User::factory()->create(['role' => 'guardian']);
        $student = User::factory()->create([
            'role' => 'student',
            'guardian_id' => $guardian->id,
        ]);
        $monitor = User::factory()->create(['role' => 'monitor']);
        $route = SchoolRoute::create([
            'name' => 'Ruta Centro',
            'direction' => 'outbound',
            'institution' => 'Colegio Central',
            'destination' => 'Colegio Central',
            'itinerary' => 'Parque principal',
            'monitor_id' => $monitor->id,
        ]);
        AbsenceNotice::create([
            'school_route_id' => $route->id,
            'student_id' => $student->id,
            'guardian_id' => $guardian->id,
            'absence_date' => '2026-12-03',
            'reason' => 'Cita médica',
        ]);
        $administrator = User::factory()->create(['role' => 'administrator']);

        $this->actingAs($monitor)
            ->get(route('absences.monitor'))
            ->assertOk()
            ->assertSee('Cita médica');

        $this->actingAs($administrator)
            ->get(route('absences.monitor'))
            ->assertOk()
            ->assertSee('Cita médica');
    }

    public function test_guardian_cannot_view_the_staff_absence_inbox(): void
    {
        $guardian = User::factory()->create(['role' => 'guardian']);

        $this->actingAs($guardian)
            ->get(route('absences.monitor'))
            ->assertForbidden();
    }

    public function test_guardian_does_not_get_an_absence_history_list(): void
    {
        $guardian = User::factory()->create(['role' => 'guardian']);
        $student = User::factory()->create([
            'role' => 'student',
            'guardian_id' => $guardian->id,
        ]);
        $route = SchoolRoute::create([
            'name' => 'Ruta Centro',
            'direction' => 'outbound',
            'institution' => 'Colegio Central',
            'destination' => 'Colegio Central',
            'itinerary' => 'Parque principal',
        ]);
        AbsenceNotice::create([
            'school_route_id' => $route->id,
            'student_id' => $student->id,
            'guardian_id' => $guardian->id,
            'absence_date' => '2026-12-03',
            'reason' => 'Motivo reservado',
        ]);

        $this->actingAs($guardian)
            ->get(route('absences.index'))
            ->assertOk()
            ->assertDontSee('Motivo reservado');
    }
}
