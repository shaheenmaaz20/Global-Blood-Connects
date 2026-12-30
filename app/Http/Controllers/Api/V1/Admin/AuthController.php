<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Central\Models\PlatformUser;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = PlatformUser::query()
            ->where('email', $data['email'])
            ->where('status', 'active')
            ->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => 'Invalid credentials.']);
        }

        $user->update(['last_login_at' => now()]);

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'data' => [
                'token'            => $token,
                'name'             => $user->name,
                'is_platform_admin' => $user->is_platform_admin,
                'preferred_locale' => $user->preferred_locale,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out.']);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        return response()->json(['data' => [
            'uuid'              => $user->uuid,
            'name'              => $user->name,
            'email'             => $user->email,
            'is_platform_admin' => $user->is_platform_admin,
            'preferred_locale'  => $user->preferred_locale,
        ]]);
    }
}
