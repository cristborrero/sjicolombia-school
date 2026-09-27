<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function student_cannot_access_filament_admin_panel(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'is_active' => true,
        ]);

        $response = $this->actingAs($student)->get('/admin');

        $response->assertStatus(403);
    }

    #[Test]
    public function admin_can_access_filament_admin_panel(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertSuccessful();
    }

    #[Test]
    public function inactive_admin_cannot_access_filament_admin_panel(): void
    {
        $inactiveAdmin = User::factory()->create([
            'role' => 'admin',
            'is_active' => false,
        ]);

        $response = $this->actingAs($inactiveAdmin)->get('/admin');

        $response->assertStatus(403);
    }

    #[Test]
    public function student_login_redirects_to_my_courses(): void
    {
        $student = User::factory()->create([
            'email' => 'student@test.com',
            'password' => bcrypt('secret123'),
            'role' => 'student',
            'is_active' => true,
        ]);

        $response = $this->post('/ingresar', [
            'email' => 'student@test.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('my-courses'));
    }

    #[Test]
    public function admin_login_redirects_to_admin_panel(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('secret123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->post('/ingresar', [
            'email' => 'admin@test.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/admin');
    }

    #[Test]
    public function inactive_user_cannot_log_in(): void
    {
        $inactive = User::factory()->create([
            'email' => 'inactive@test.com',
            'password' => bcrypt('secret123'),
            'role' => 'student',
            'is_active' => false,
        ]);

        $response = $this->post('/ingresar', [
            'email' => 'inactive@test.com',
            'password' => 'secret123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    #[Test]
    public function admin_sees_panel_admin_link_in_navigation(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get('/');

        $response->assertSee('Panel Admin');
    }

    #[Test]
    public function student_does_not_see_panel_admin_link_in_navigation(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'is_active' => true,
        ]);

        $response = $this->actingAs($student)->get('/');

        $response->assertDontSee('Panel Admin');
    }
}
