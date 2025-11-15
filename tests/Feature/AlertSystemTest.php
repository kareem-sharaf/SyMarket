<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\Crypto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Alert System Tests
 * اختبارات نظام التنبيهات
 */
class AlertSystemTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test user can create alert
     * اختبار إنشاء المستخدم لتنبيه
     */
    public function test_user_can_create_alert(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/alerts', [
            'type' => 'crypto',
            'symbol' => 'BTC',
            'target_value' => 50000,
        ]);

        $response->assertRedirect('/alerts')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('alerts', [
            'user_id' => $user->id,
            'type' => 'crypto',
            'symbol' => 'BTC',
            'target_value' => 50000,
        ]);
    }

    /**
     * Test user can view their alerts
     * اختبار عرض المستخدم لتنبيهاته
     */
    public function test_user_can_view_alerts(): void
    {
        $user = User::factory()->create();
        Alert::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/alerts');

        $response->assertStatus(200)
            ->assertViewHas('alerts');
    }

    /**
     * Test user can delete their alert
     * اختبار حذف المستخدم لتنبيهه
     */
    public function test_user_can_delete_alert(): void
    {
        $user = User::factory()->create();
        $alert = Alert::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->delete("/alerts/{$alert->id}");

        $response->assertRedirect('/alerts');
        
        $this->assertDatabaseMissing('alerts', ['id' => $alert->id]);
    }

    /**
     * Test user cannot delete other user's alert
     * اختبار عدم حذف المستخدم لتنبيه مستخدم آخر
     */
    public function test_user_cannot_delete_other_user_alert(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $alert = Alert::factory()->create(['user_id' => $user2->id]);

        $response = $this->actingAs($user1)->delete("/alerts/{$alert->id}");

        $response->assertStatus(403);
    }
}
