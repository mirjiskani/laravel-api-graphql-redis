<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request):JsonResponse
    {
        $request->authenticate();
        $user =$request->user();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => 'User authenticated successfully',
            'user' => new \App\Http\Resources\UserResource($user),
            'access_token' => $token,
            // 'token_type' => 'Bearer',
        ], 200);

        // $request->session()->regenerate();

        // return response()->noContent();
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): Response
    {
        // Auth::guard('web')->logout();

        // $request->session()->invalidate();

        // $request->session()->regenerateToken();
       /// $user = $request->user();
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
