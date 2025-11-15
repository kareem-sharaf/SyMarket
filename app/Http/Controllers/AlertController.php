<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlertController extends Controller
{
    public function index()
    {
        return view('alerts.index', [
            'alerts' => Auth::user()->alerts()->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:currency,stock,crypto',
            'symbol' => 'required|string|max:10',
            'target_value' => 'required|numeric|min:0',
        ]);

        Alert::create([
            'user_id' => Auth::id(),
            ...$validated,
        ]);

        return redirect()->route('alerts.index')->with('success', __('messages.notifications.alert_created'));
    }

    public function destroy(Alert $alert)
    {
        if ($alert->user_id !== Auth::id()) {
            abort(403);
        }

        $alert->delete();
        return redirect()->route('alerts.index')->with('success', __('messages.notifications.alert_deleted'));
    }
}

