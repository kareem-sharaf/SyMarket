<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = Session::get('locale');

        if (! $locale) {
            $locale = Config::get('app.locale');
        }

        if (! in_array($locale, Config::get('app.supported_locales', []), true)) {
            $locale = Config::get('app.locale');
        }

        App::setLocale($locale);

        // share direction for views
        view()->share('isRtl', $locale === 'ar');

        return $next($request);
    }
}
