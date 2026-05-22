<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Login a driver and return Sanctum token.
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account has been deactivated.'],
            ]);
        }

        if (!$user->isDriver()) {
            throw ValidationException::withMessages([
                'email' => ['Only drivers can access the mobile app.'],
            ]);
        }

        // Revoke previous tokens for this device
        $user->tokens()->where('name', $request->device_name)->delete();

        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role->value,
                ],
                'driver' => $user->driver ? [
                    'id' => $user->driver->id,
                    'phone' => $user->driver->phone,
                    'license_number' => $user->driver->license_number,
                    'status' => $user->driver->status->value,
                    'vehicle' => $user->driver->vehicle ? [
                        'id' => $user->driver->vehicle->id,
                        'plate_number' => $user->driver->vehicle->plate_number,
                        'type' => $user->driver->vehicle->type->value,
                    ] : null,
                ] : null,
                'token' => $token,
            ],
        ]);
    }

    /**
     * Logout and revoke current token.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully',
        ]);
    }

    /**
     * Get current user profile.
     */
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->load('driver.vehicle');

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role->value,
                ],
                'driver' => $user->driver ? [
                    'id' => $user->driver->id,
                    'phone' => $user->driver->phone,
                    'license_number' => $user->driver->license_number,
                    'license_expiry' => $user->driver->license_expiry?->format('Y-m-d'),
                    'status' => $user->driver->status->value,
                    'is_active' => $user->driver->is_active,
                    'vehicle' => $user->driver->vehicle ? [
                        'id' => $user->driver->vehicle->id,
                        'plate_number' => $user->driver->vehicle->plate_number,
                        'type' => $user->driver->vehicle->type->value,
                        'brand' => $user->driver->vehicle->brand,
                        'model' => $user->driver->vehicle->model,
                    ] : null,
                ] : null,
            ],
        ]);
    }
}
