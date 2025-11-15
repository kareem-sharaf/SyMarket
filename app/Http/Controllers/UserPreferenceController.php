<?php

namespace App\Http\Controllers;

use App\Models\UserPreference;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserPreferenceController extends Controller
{
    /**
     * Get user preferences
     * الحصول على تفضيلات المستخدم
     */
    public function index(): JsonResponse
    {
        $preferences = UserPreference::where('user_id', Auth::id())
            ->pluck('value', 'key')
            ->map(fn($value) => json_decode($value, true))
            ->toArray();

        return response()->json([
            'success' => true,
            'data' => $preferences,
        ]);
    }

    /**
     * Update user preferences
     * تحديث تفضيلات المستخدم
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'dashboard_cards' => ['required', 'array'],
        ]);

        $dashboardCards = $validated['dashboard_cards'];

        // Ensure all required keys exist with boolean values
        $preferences = [
            'currencies' => isset($dashboardCards['currencies']) ? (bool)$dashboardCards['currencies'] : true,
            'stocks' => isset($dashboardCards['stocks']) ? (bool)$dashboardCards['stocks'] : true,
            'cryptos' => isset($dashboardCards['cryptos']) ? (bool)$dashboardCards['cryptos'] : true,
            'news' => isset($dashboardCards['news']) ? (bool)$dashboardCards['news'] : true,
        ];

        UserPreference::setValue(Auth::id(), 'dashboard_cards', $preferences);

        return response()->json([
            'success' => true,
            'message' => __('messages.notifications.preferences_saved'),
            'data' => [
                'dashboard_cards' => $preferences,
            ],
        ]);
    }
}

