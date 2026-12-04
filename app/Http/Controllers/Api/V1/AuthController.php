<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RegisterUserRequest;
use App\Http\Requests\Api\LoginUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use App\Http\Traits\ApiResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use ApiResponse;

    /**
     * Register a new user.
     */
    public function register(RegisterUserRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $token = Auth::guard('api')->login($user);

        return $this->ok(
            'Registration successful',
            $this->formatToken($token)
        );
    }

    /**
     * Login user.
     */
    public function login(LoginUserRequest $request)
    {
        $credentials = $request->validated();

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        return $this->ok(
            'Login successful',
            $this->formatToken($token)
        );
    }
    public function me()
    {
        $user = Auth::guard('api')->user();

        return $this->ok('User retrieved successfully', $user);
    }

    protected function formatToken(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60
        ];
    }

    public function refresh()
    {
        $token = Auth::guard('api')->refresh();

        return $this->ok(
            'Token refreshed successfully',
            $this->formatToken($token)
        );
    }

    public function logout()
    {
        Auth::guard('api')->logout();

        return $this->ok('Logout successful');
    }
}

