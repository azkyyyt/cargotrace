<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_landing_page_before_login(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200)
            ->assertSee('CargoTrace')
            ->assertSee(route('login'));

        $loginResponse = $this->get('/login');
        $loginResponse->assertStatus(200)
            ->assertDontSee('Akses Cepat Demo');
    }

    public function test_authenticated_user_is_redirected_to_dashboard(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/');
        $response->assertRedirect('/dashboard');
    }
}
