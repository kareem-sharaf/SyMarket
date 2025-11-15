<?php

namespace App\Http\Controllers;

use App\Http\Controllers\UniRateController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class CurrencyDetailController extends Controller
{
    public function index(Request $request)
    {
        return App::make(UniRateController::class)->rates($request);
    }
}
