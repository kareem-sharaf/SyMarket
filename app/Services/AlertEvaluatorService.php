<?php

namespace App\Services;

use App\Events\NotificationSent;
use App\Models\Alert;
use App\Models\Crypto;
use App\Models\Currency;
use App\Models\Stock;
use App\Notifications\PriceAlertNotification;
use App\Repositories\Eloquent\AlertRepository;
use Illuminate\Support\Carbon;

class AlertEvaluatorService
{
    public function __construct(private readonly AlertRepository $alerts) {}

    public function evaluateForSymbol(string $type, string $symbol): void
    {
        $pending = $this->alerts->pendingForSymbol($type, $symbol);
        foreach ($pending as $alert) {
            $current = $this->readCurrentValue($type, $symbol);
            if ($current === null) {
                continue;
            }
            if ($current >= (float) $alert->target_value) {
                // Send email notification
                // إرسال إشعار بالبريد الإلكتروني
                $alert->user?->notify(new PriceAlertNotification($type, $symbol, $current, $alert->target_value));

                // Broadcast real-time notification via WebSocket
                // بث إشعار فوري عبر WebSocket
                $message = ucfirst($type) . " {$symbol} reached target price: $" . number_format($current, 2);
                event(new NotificationSent(
                    $alert->user_id,
                    $message,
                    'alert',
                    [
                        'alert_id' => $alert->id,
                        'type' => $type,
                        'symbol' => $symbol,
                        'current_price' => $current,
                        'target_value' => $alert->target_value,
                    ]
                ));

                // Mark alert as notified
                // تحديد التنبيه كمُبلّغ عنه
                $alert->notified_at = Carbon::now();
                $alert->save();
            }
        }
    }

    private function readCurrentValue(string $type, string $symbol): ?float
    {
        return match ($type) {
            'crypto' => optional(Crypto::query()->where('symbol', $symbol)->first())->price,
            'stock' => optional(Stock::query()->where('symbol', $symbol)->first())->price,
            'currency' => optional(Currency::query()->where('symbol', $symbol)->first())->rate,
            default => null,
        };
    }
}
