<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CommunityReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_download_a_filtered_users_pdf_report(): void
    {
        $administrator = User::factory()->create(['role' => 'administrator']);
        User::factory()->create([
            'role' => 'driver',
            'driver_license' => 'LIC-100',
            'school_transport_permit' => 'PER-100',
            'vehicle_capacity' => 18,
        ]);

        $response = $this->actingAs($administrator)
            ->get(route('community.report.pdf', ['role' => 'driver', 'status' => 'active']));

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_non_administrators_cannot_download_users_report(): void
    {
        $user = User::factory()->create(['role' => 'guardian']);

        $this->actingAs($user)
            ->get(route('community.report.pdf'))
            ->assertForbidden();
    }

    public function test_only_administrators_can_view_private_driver_documents(): void
    {
        Storage::fake('local');
        $path = UploadedFile::fake()->create('licencia.jpg', 10, 'image/jpeg')->store('driver-documents', 'local');
        $driver = User::factory()->create([
            'role' => 'driver',
            'driver_license_document' => $path,
        ]);
        $administrator = User::factory()->create(['role' => 'administrator']);
        $guardian = User::factory()->create(['role' => 'guardian']);

        $this->actingAs($administrator)
            ->get(route('community.documents.show', [$driver, 'license']))
            ->assertOk();

        $this->actingAs($guardian)
            ->get(route('community.documents.show', [$driver, 'license']))
            ->assertForbidden();
    }

    public function test_community_shows_driver_documents_and_vehicle_specifications(): void
    {
        $administrator = User::factory()->create(['role' => 'administrator']);
        $driver = User::factory()->create([
            'role' => 'driver',
            'driver_license_document' => 'driver-documents/license.pdf',
            'school_transport_permit_document' => 'driver-documents/permit.pdf',
        ]);
        Vehicle::create([
            'driver_id' => $driver->id,
            'plate' => 'XYZ789',
            'model' => 'Buseta 2023',
            'color' => 'Amarillo',
            'engine_number' => 'MOTOR-XYZ',
            'chassis_number' => 'CHASIS-XYZ',
        ]);

        $this->actingAs($administrator)
            ->get(route('community.index', ['role' => 'driver']))
            ->assertOk()
            ->assertSee('Ver documento')
            ->assertSee('XYZ789')
            ->assertSee('CHASIS-XYZ');
    }

    public function test_only_an_administrator_can_approve_a_pending_administrator(): void
    {
        $pendingAdministrator = User::factory()->create([
            'role' => 'administrator',
            'status' => 'pending',
        ]);
        $guardian = User::factory()->create(['role' => 'guardian']);
        $administrator = User::factory()->create(['role' => 'administrator']);

        $this->actingAs($guardian)
            ->patch(route('community.status', $pendingAdministrator), ['status' => 'active'])
            ->assertForbidden();

        $this->assertSame('pending', $pendingAdministrator->fresh()->status);

        $this->actingAs($administrator)
            ->patch(route('community.status', $pendingAdministrator), ['status' => 'active'])
            ->assertRedirect();

        $this->assertSame('active', $pendingAdministrator->fresh()->status);
    }
}
