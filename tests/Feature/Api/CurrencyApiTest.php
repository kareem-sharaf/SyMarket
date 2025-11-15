<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CurrencyApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test GET /api/v1/currencies returns list of currencies
     */
    public function test_can_list_currencies(): void
    {
        $response = $this->getJson('/api/v1/currencies');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => [
                        'id',
                        'symbol',
                        'name',
                        'rate',
                        'change_percent',
                        'updated_at',
                    ],
                ],
                'count',
            ])
            ->assertJson([
                'success' => true,
            ]);
    }

    /**
     * Test GET /api/v1/currencies/{symbol} returns specific currency
     */
    public function test_can_get_currency_by_symbol(): void
    {
        // First, ensure we have currencies
        $listResponse = $this->getJson('/api/v1/currencies');
        $currencies = $listResponse->json('data');

        if (count($currencies) > 0) {
            $symbol = $currencies[0]['symbol'];

            $response = $this->getJson("/api/v1/currencies/{$symbol}");

            $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'id',
                        'symbol',
                        'name',
                        'rate',
                        'change_percent',
                        'updated_at',
                    ],
                ])
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'symbol' => $symbol,
                    ],
                ]);
        }
    }

    /**
     * Test GET /api/v1/currencies/{symbol} returns 404 for invalid symbol
     */
    public function test_returns_404_for_invalid_currency_symbol(): void
    {
        $response = $this->getJson('/api/v1/currencies/INVALID');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Currency not found',
            ]);
    }
}
