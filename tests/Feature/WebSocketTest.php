<?php

namespace Tests\Feature;

use App\Events\PriceUpdated;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class WebSocketTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test PriceUpdated event can be fired
     */
    public function test_price_updated_event_can_be_fired(): void
    {
        Event::fake();

        $event = new PriceUpdated('currency', [
            'symbol' => 'USD',
            'name' => 'US Dollar',
            'rate' => 1.0,
            'change_percent' => 0.5,
        ]);

        event($event);

        Event::assertDispatched(PriceUpdated::class, function ($e) {
            return $e->type === 'currency' && $e->data['symbol'] === 'USD';
        });
    }

    /**
     * Test PriceUpdated event has correct structure
     */
    public function test_price_updated_event_structure(): void
    {
        $event = new PriceUpdated('stock', [
            'symbol' => 'AAPL',
            'name' => 'Apple Inc.',
            'price' => 150.25,
            'change_percent' => 2.5,
        ]);

        $this->assertEquals('stock', $event->type);
        $this->assertEquals('AAPL', $event->data['symbol']);
        $this->assertEquals(150.25, $event->data['price']);
    }

    /**
     * Test PriceUpdated broadcasts to correct channel
     */
    public function test_price_updated_broadcasts_to_correct_channel(): void
    {
        $event = new PriceUpdated('crypto', ['symbol' => 'BTC']);

        $channels = $event->broadcastOn();

        $this->assertCount(1, $channels);
        $this->assertEquals('price-updates', $channels[0]->name);
    }
}

