<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * User Management Tests
 * اختبارات إدارة المستخدمين
 */
class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    /**
     * Test admin can list users
     * اختبار عرض المدير لقائمة المستخدمين
     */
    public function test_admin_can_list_users(): void
    {
        User::factory()->count(5)->create(['role' => 'user']);

        $response = $this->actingAs($this->admin)->get('/admin/users');

        $response->assertStatus(200)
            ->assertViewHas('users');
    }

    /**
     * Test admin can create user
     * اختبار إنشاء المدير لمستخدم جديد
     */
    public function test_admin_can_create_user(): void
    {
        $userData = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'user',
        ];

        $response = $this->actingAs($this->admin)->post('/admin/users', $userData);

        $response->assertRedirect('/admin/users')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'user',
        ]);
    }

    /**
     * Test admin can update user
     * اختبار تحديث المدير لمستخدم
     */
    public function test_admin_can_update_user(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($this->admin)->put("/admin/users/{$user->id}", [
            'name' => 'Updated Name',
            'email' => $user->email,
            'role' => 'admin',
        ]);

        $response->assertRedirect('/admin/users');
        
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'role' => 'admin',
        ]);
    }

    /**
     * Test admin can delete user
     * اختبار حذف المدير لمستخدم
     */
    public function test_admin_can_delete_user(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($this->admin)->delete("/admin/users/{$user->id}");

        $response->assertRedirect('/admin/users');
        
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    /**
     * Test admin cannot delete themselves
     * اختبار عدم حذف المدير لنفسه
     */
    public function test_admin_cannot_delete_themselves(): void
    {
        $response = $this->actingAs($this->admin)->delete("/admin/users/{$this->admin->id}");

        $response->assertRedirect('/admin/users')
            ->assertSessionHas('error');
    }
}

