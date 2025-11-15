<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class LocaleController extends Controller
{
    /**
     * Update the active locale.
     */
    public function switch(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => 'required|string|in:' . implode(',', Config::get('app.supported_locales')),
        ]);

        Session::put('locale', $validated['locale']);

        $redirectUrl = $request->input('redirect');

        if (! is_string($redirectUrl) || ! Str::startsWith($redirectUrl, url('/'))) {
            $redirectUrl = url()->previous();
        }

        return redirect($redirectUrl)->with('success', __('messages.notifications.language_changed'));
    }
}

