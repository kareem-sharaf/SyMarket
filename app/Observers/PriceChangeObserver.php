<?php

namespace App\Observers;

use App\Models\Crypto;
use App\Models\Currency;
use App\Models\Stock;
use App\Services\AlertEvaluatorService;

class PriceChangeObserver
{
    public function __construct(
        private readonly AlertEvaluatorService $alertEvaluator,
    ) {}

    public function updated(Currency|Stock|Crypto $model): void
    {
        $changedFields = ['price', 'rate'];
        $wasChanged = false;

        foreach ($changedFields as $field) {
            if (method_exists($model, 'wasChanged') && $model->wasChanged($field)) {
                $wasChanged = true;
                break;
            }
        }

        if (!$wasChanged) {
            return;
        }

        $type = match (true) {
            $model instanceof Currency => 'currency',
            $model instanceof Stock => 'stock',
            $model instanceof Crypto => 'crypto',
            default => null,
        };

        if ($type && property_exists($model, 'symbol') && isset($model->symbol)) {
            $this->alertEvaluator->evaluateForSymbol($type, $model->symbol);
        }
    }
}
