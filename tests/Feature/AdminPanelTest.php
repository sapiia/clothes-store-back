<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'web')->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }

    public function test_admin_can_view_orders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'web')->get('/admin/orders');

        $response->assertStatus(200);
        $response->assertSee('Orders');
    }

    public function test_admin_can_view_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'web')->get('/admin/users');

        $response->assertStatus(200);
        $response->assertSee('Users');
    }

    public function test_admin_can_view_analytics(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'web')->get('/admin/analytics');

        $response->assertStatus(200);
        $response->assertSee('Analytics');
    }

    public function test_non_admin_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($user, 'web')->get('/admin/dashboard');

        $response->assertStatus(403);
    }
}
