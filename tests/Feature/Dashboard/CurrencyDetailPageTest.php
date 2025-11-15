<?php

namespace Tests\Feature\Dashboard;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CurrencyDetailPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test currency detail page requires authentication
     */
    public function test_currency_detail_page_requires_authentication(): void
    {
        $response = $this->get('/dashboard/currencies');

        $response->assertRedirect('/login');
    }

    /**
     * Test authenticated user can access currency detail page
     */
    public function test_authenticated_user_can_access_currency_detail_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard/currencies');

        $response->assertStatus(200)
            ->assertViewIs('dashboard.currencies')
            ->assertViewHas(['currencies', 'search', 'sortBy', 'sortOrder']);
    }

    /**
     * Test currency detail page with search
     */
    public function test_currency_detail_page_with_search(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard/currencies?search=USD');

        $response->assertStatus(200)
            ->assertViewIs('dashboard.currencies');
    }

    /**
     * Test currency detail page with sorting
     */
    public function test_currency_detail_page_with_sorting(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get('/dashboard/currencies?sort_by=symbol&sort_order=desc');

        $response->assertStatus(200)
            ->assertViewIs('dashboard.currencies')
            ->assertViewHas('sortBy', 'symbol')
            ->assertViewHas('sortOrder', 'desc');
    }
}
