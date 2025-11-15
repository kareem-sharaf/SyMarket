<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Admin Access Tests
 * اختبارات وصول المدير
 */
class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test non-admin cannot access admin routes
     * اختبار عدم وصول المستخدم العادي لمسارات المدير
     */
    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get('/admin');

        $response->assertStatus(403);
    }

    /**
     * Test admin can access admin dashboard
     * اختبار وصول المدير للوحة التحكم
     */
    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200)
            ->assertViewIs('admin.index');
    }

    /**
     * Test unauthenticated user redirected to login
     * اختبار إعادة توجيه المستخدم غير المصادق عليه
     */
    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/login');
    }

    /**
     * Test admin can access user management
     * اختبار وصول المدير لإدارة المستخدمين
     */
    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertStatus(200)
            ->assertViewIs('admin.users.index');
    }

    /**
     * Test non-admin cannot access user management
     * اختبار عدم وصول المستخدم العادي لإدارة المستخدمين
     */
    public function test_non_admin_cannot_access_user_management(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get('/admin/users');

        $response->assertStatus(403);
    }
}

