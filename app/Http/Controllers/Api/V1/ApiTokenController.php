<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * API Token Management Controller
 * Manages API token creation and revocation for authenticated users
 */
class ApiTokenController extends Controller
{
    /**
     * Create a new API token for the authenticated user
     * Creates an API token that can be used to authenticate API requests
     *
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'abilities' => ['nullable', 'array'],
        ]);

        $abilities = $validated['abilities'] ?? ['*'];

        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $user = Auth::user();

        // Check if Sanctum is available
        if (!method_exists($user, 'createToken')) {
            return response()->json([
                'success' => false,
                'message' => 'Sanctum is not installed. Please run: composer require laravel/sanctum',
            ], 503);
        }

        $token = $user->createToken($validated['name'], $abilities);

        return response()->json([
            'success' => true,
            'message' => 'API token created successfully',
            'data' => [
                'token' => $token->plainTextToken,
                'name' => $validated['name'],
                'abilities' => $abilities,
            ],
        ], 201);
    }

    /**
     * Revoke all API tokens for the authenticated user
     *
     * @return JsonResponse
     */
    public function destroy(): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $user = Auth::user();

        // Check if Sanctum is available
        if (!method_exists($user, 'tokens')) {
            return response()->json([
                'success' => false,
                'message' => 'Sanctum is not installed. Please run: composer require laravel/sanctum',
            ], 503);
        }

        $user->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'All API tokens revoked successfully',
        ]);
    }
}
