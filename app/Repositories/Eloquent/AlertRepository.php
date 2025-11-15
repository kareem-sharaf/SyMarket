<?php

namespace App\Repositories\Eloquent;

use App\Models\Alert;
use Illuminate\Database\Eloquent\Collection;

class AlertRepository extends BaseRepository
{
    public function __construct(Alert $model)
    {
        parent::__construct($model);
    }

    public function pendingForSymbol(string $type, string $symbol): Collection
    {
        return $this->model
            ->newQuery()
            ->where('type', $type)
            ->where('symbol', $symbol)
            ->whereNull('notified_at')
            ->get();
    }
}


