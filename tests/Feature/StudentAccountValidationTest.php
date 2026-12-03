<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAccountValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guardian_cannot_create_a_student_outside_five_to_eighteen(): void
    {
        $guardian = User::factory()->create(['role' => 'guardian']);

        foreach ([4, 19] as $index => $age) {
            $this->actingAs($guardian)
                ->from('/students/create')
                ->post(route('students.store'), [
                    'name' => 'Student',
                    'last_name' => 'Test',
                    'document_type' => 'ti',
                    'document' => '1234567890',
                    'address' => 'Calle 1',
                    'age' => $age,
                    'phone' => '3001234567',
                    'email' => 'student-out-of-age-'.$index.'@example.com',
                    'password' => 'Pass123!',
                    'password_confirmation' => 'Pass123!',
                ])
                ->assertSessionHasErrors('age');
        }
    }

    public function test_guardian_cannot_create_a_student_with_invalid_document_or_phone_lengths(): void
    {
        $guardian = User::factory()->create(['role' => 'guardian']);

        $this->actingAs($guardian)
            ->from('/students/create')
            ->post(route('students.store'), [
                'name' => 'Student',
                'last_name' => 'Test',
                'document_type' => 'ti',
                'document' => '12345',
                'address' => 'Calle 1',
                'age' => 18,
                'phone' => '300123456',
                'email' => 'student-invalid-lengths@example.com',
                'password' => 'Pass123!',
                'password_confirmation' => 'Pass123!',
            ])
            ->assertSessionHasErrors(['document', 'phone']);
    }
}
