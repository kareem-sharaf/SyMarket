<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test analytics page requires authentication
     */
    public function test_analytics_page_requires_authentication(): void
    {
        $response = $this->get('/dashboard/analytics');

        $response->assertRedirect('/login');
    }

    /**
     * Test authenticated user can access analytics page
     */
    public function test_authenticated_user_can_access_analytics(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard/analytics');

        $response->assertStatus(200)
            ->assertViewIs('dashboard.analytics')
            ->assertViewHas(['currencyTrends', 'topStocks', 'cryptoVolatility']);
    }

    /**
     * Test CSV export for currencies
     */
    public function test_can_export_currencies_csv(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard/analytics/export/currencies');

        $response->assertStatus(200)
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->assertHeader('Content-Disposition');
    }

    /**
     * Test CSV export for stocks
     */
    public function test_can_export_stocks_csv(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard/analytics/export/stocks');

        $response->assertStatus(200)
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }
}

