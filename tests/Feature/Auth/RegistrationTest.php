<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        Storage::fake('local');

        $response = $this->post('/register', [
            'name' => 'Test',
            'last_name' => 'Driver',
            'document_type' => 'cc',
            'document' => '1234567890',
            'role' => 'driver',
            'age' => 35,
            'phone' => '3001234567',
            'email' => 'test@example.com',
            'password' => 'Pass123!',
            'password_confirmation' => 'Pass123!',
            'driver_license_document' => UploadedFile::fake()->create('licencia.pdf', 100, 'application/pdf'),
            'school_transport_permit_document' => UploadedFile::fake()->create('permiso.pdf', 100, 'application/pdf'),
            'vehicle_capacity' => 20,
            'vehicle_plate' => 'ABC123',
            'vehicle_model' => 'Buseta 2022',
            'vehicle_color' => 'Amarillo',
            'vehicle_engine_number' => 'MOTOR-123',
            'vehicle_chassis_number' => 'CHASIS-123',
            'vehicle_description' => 'Vehículo de transporte escolar',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'driver',
            'vehicle_capacity' => 20,
            'address' => null,
        ]);
        $driver = User::where('email', 'test@example.com')->firstOrFail();
        Storage::disk('local')->assertExists($driver->driver_license_document);
        Storage::disk('local')->assertExists($driver->school_transport_permit_document);
        $this->assertDatabaseHas('vehicles', [
            'driver_id' => $driver->id,
            'plate' => 'ABC123',
            'model' => 'Buseta 2022',
            'engine_number' => 'MOTOR-123',
            'chassis_number' => 'CHASIS-123',
        ]);
    }

    public function test_guardian_registration_creates_a_linked_student_profile(): void
    {
        $this->post('/register', [
            'name' => 'Test',
            'last_name' => 'Guardian',
            'document_type' => 'cc',
            'document' => '1234567890',
            'role' => 'guardian',
            'address' => 'Calle 1',
            'age' => 35,
            'phone' => '3001234567',
            'email' => 'guardian@example.com',
            'password' => 'Pass123!',
            'password_confirmation' => 'Pass123!',
            'student_name' => 'Test',
            'student_last_name' => 'Student',
            'student_document_type' => 'ti',
            'student_document' => '9876543210',
            'student_age' => 18,
            'student_email' => 'student@example.com',
            'student_password' => 'Pass123!',
            'student_password_confirmation' => 'Pass123!',
        ])->assertRedirect(route('login'));

        $guardianId = User::where('email', 'guardian@example.com')->value('id');
        $this->assertDatabaseHas('users', [
            'email' => 'student@example.com',
            'role' => 'student',
            'guardian_id' => $guardianId,
            'age' => 18,
        ]);
        $this->assertDatabaseMissing('vehicles', [
            'driver_id' => $guardianId,
        ]);
    }

    public function test_pending_administrator_must_be_approved_before_login(): void
    {
        $this->post('/register', [
            'name' => 'Pending',
            'last_name' => 'Administrator',
            'document_type' => 'cc',
            'document' => '1234567890',
            'role' => 'administrator',
            'age' => 35,
            'phone' => '3001234567',
            'email' => 'pending-admin@example.com',
            'password' => 'Pass123!',
            'password_confirmation' => 'Pass123!',
        ])->assertRedirect(route('login'));

        $pendingAdministrator = User::where('email', 'pending-admin@example.com')->firstOrFail();
        $this->assertSame('pending', $pendingAdministrator->status);

        $this->post('/login', [
            'email' => 'pending-admin@example.com',
            'password' => 'Pass123!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_monitor_registration_does_not_require_an_address(): void
    {
        $this->post('/register', [
            'name' => 'Test',
            'last_name' => 'Monitor',
            'document_type' => 'cc',
            'document' => '1234567890',
            'role' => 'monitor',
            'age' => 30,
            'phone' => '3001234567',
            'email' => 'monitor@example.com',
            'password' => 'Pass123!',
            'password_confirmation' => 'Pass123!',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'monitor@example.com',
            'role' => 'monitor',
            'address' => null,
        ]);
    }

    public function test_guardian_registration_still_requires_an_address(): void
    {
        $this->from('/register')
            ->post('/register', [
                'name' => 'Test',
                'last_name' => 'Guardian',
                'document_type' => 'cc',
                'document' => '1234567890',
                'role' => 'guardian',
                'age' => 35,
                'phone' => '3001234567',
                'email' => 'guardian-without-address@example.com',
                'password' => 'Pass123!',
                'password_confirmation' => 'Pass123!',
            ])
            ->assertSessionHasErrors('address');
    }

    public function test_adult_roles_cannot_register_with_a_student_identity_card(): void
    {
        foreach (['guardian', 'driver', 'monitor', 'administrator'] as $index => $role) {
            $this->from('/register')
                ->post('/register', [
                    'name' => 'Adult',
                    'last_name' => 'User',
                    'document_type' => 'ti',
                    'document' => '123456789'.(string) $index,
                    'role' => $role,
                    'age' => 35,
                    'phone' => '3001234567',
                    'email' => 'adult-'.$role.'@example.com',
                    'password' => 'Pass123!',
                    'password_confirmation' => 'Pass123!',
                ])
                ->assertSessionHasErrors('document_type');
        }
    }

    public function test_registration_rejects_documents_outside_six_to_ten_digits_and_invalid_phone_lengths(): void
    {
        foreach (['12345', '12345678901'] as $index => $document) {
            $this->from('/register')
                ->post('/register', [
                    'name' => 'Test',
                    'last_name' => 'Monitor',
                    'document_type' => 'cc',
                    'document' => $document,
                    'role' => 'monitor',
                    'age' => 30,
                    'phone' => $index === 0 ? '300123456' : '30012345678',
                    'email' => 'monitor-invalid-'.$index.'@example.com',
                    'password' => 'Pass123!',
                    'password_confirmation' => 'Pass123!',
                ])
                ->assertSessionHasErrors(['document', 'phone']);
        }
    }

    public function test_adult_registration_rejects_ages_outside_eighteen_to_seventy_five(): void
    {
        foreach ([17, 76] as $index => $age) {
            $this->from('/register')
                ->post('/register', [
                    'name' => 'Test',
                    'last_name' => 'Monitor',
                    'document_type' => 'cc',
                    'document' => '123456789'.(string) $index,
                    'role' => 'monitor',
                    'age' => $age,
                    'phone' => '3001234567',
                    'email' => 'monitor-age-'.$index.'@example.com',
                    'password' => 'Pass123!',
                    'password_confirmation' => 'Pass123!',
                ])
                ->assertSessionHasErrors('age');
        }
    }

    public function test_guardian_cannot_register_a_student_over_eighteen(): void
    {
        $this->from('/register')
            ->post('/register', [
                'name' => 'Test',
                'last_name' => 'Guardian',
                'document_type' => 'cc',
                'document' => '1234567890',
                'role' => 'guardian',
                'address' => 'Calle 1',
                'age' => 35,
                'phone' => '3001234567',
                'email' => 'guardian-age-limit@example.com',
                'password' => 'Pass123!',
                'password_confirmation' => 'Pass123!',
                'student_name' => 'Test',
                'student_last_name' => 'Student',
                'student_document_type' => 'ti',
                'student_document' => '9876543210',
                'student_age' => 19,
                'student_email' => 'student-age-limit@example.com',
                'student_password' => 'Pass123!',
                'student_password_confirmation' => 'Pass123!',
            ])
            ->assertSessionHasErrors('student_age');
    }
}
