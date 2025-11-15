<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PriceUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $type; // 'currency', 'stock', 'crypto'
    public array $data;

    /**
     * Create a new event instance.
     * إنشاء مثيل حدث جديد
     */
    public function __construct(string $type, array $data)
    {
        $this->type = $type;
        $this->data = $data;
    }

    /**
     * Get the channels the event should broadcast on.
     * الحصول على القنوات التي يجب بث الحدث عليها
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('price-updates'),
        ];
    }

    /**
     * The event's broadcast name.
     * اسم بث الحدث
     */
    public function broadcastAs(): string
    {
        return 'price.updated';
    }
}

