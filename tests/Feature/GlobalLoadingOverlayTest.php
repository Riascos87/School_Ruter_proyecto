<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalLoadingOverlayTest extends TestCase
{
    use RefreshDatabase;

    public function test_loading_animation_is_available_in_public_guest_and_authenticated_layouts(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('id="sr-global-loader"', false)
            ->assertSee('Preparando tu recorrido...');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('id="sr-global-loader"', false);

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('id="sr-global-loader"', false);
    }
}
