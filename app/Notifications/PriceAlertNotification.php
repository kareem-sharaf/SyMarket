<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PriceAlertNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private readonly string $type,
        private readonly string $symbol,
        private readonly float $current,
        private readonly float $target,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Price Alert Triggered')
            ->greeting('Hello!')
            ->line("Your {$this->type} alert for {$this->symbol} has been triggered.")
            ->line("Current: {$this->current} | Target: {$this->target}")
            ->line('Thank you for using SyMarket!');
    }
}


