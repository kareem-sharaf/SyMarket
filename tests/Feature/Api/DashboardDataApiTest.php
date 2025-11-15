<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DashboardDataApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test GET /api/v1/dashboard-data returns combined data
     */
    public function test_can_get_dashboard_data(): void
    {
        $response = $this->getJson('/api/v1/dashboard-data');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'currencies',
                    'stocks',
                    'cryptos',
                    'news',
                ],
                'timestamp',
            ])
            ->assertJson([
                'success' => true,
            ]);
    }

    /**
     * Test dashboard data includes all required sections
     */
    public function test_dashboard_data_includes_all_sections(): void
    {
        $response = $this->getJson('/api/v1/dashboard-data');

        $response->assertStatus(200);

        $data = $response->json('data');

        $this->assertArrayHasKey('currencies', $data);
        $this->assertArrayHasKey('stocks', $data);
        $this->assertArrayHasKey('cryptos', $data);
        $this->assertArrayHasKey('news', $data);

        // Verify all are arrays
        $this->assertIsArray($data['currencies']);
        $this->assertIsArray($data['stocks']);
        $this->assertIsArray($data['cryptos']);
        $this->assertIsArray($data['news']);
    }
}
