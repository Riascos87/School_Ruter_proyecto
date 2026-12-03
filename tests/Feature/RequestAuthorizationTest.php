<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RequestAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_cannot_view_or_submit_transport_requests(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)
            ->get(route('requests.index'))
            ->assertForbidden();

        $this->actingAs($student)
            ->post(route('requests.store'), [
                'type' => 'student_route',
                'reason' => 'Necesito una ruta',
                'note' => 'Solicitud de prueba',
            ])
            ->assertForbidden();
    }
}
