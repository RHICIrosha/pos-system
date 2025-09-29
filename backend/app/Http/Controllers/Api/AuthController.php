<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Login user and create token
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Account is deactivated'
            ], 403);
        }

        // Update last login
        $user->update(['last_login_at' => now()]);

        // Create token with abilities based on user role
        $abilities = $this->getUserAbilities($user->role);
        $token = $user->createToken('pos-token', $abilities)->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'last_login_at' => $user->last_login_at
                ],
                'token' => $token,
                'abilities' => $abilities
            ]
        ]);
    }

    /**
     * Logout user and revoke token
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout successful'
        ]);
    }

    /**
     * Get authenticated user information
     */
    public function user(Request $request): JsonResponse
    {
        $user = $request->user();
        
        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_active' => $user->is_active,
                    'last_login_at' => $user->last_login_at,
                    'created_at' => $user->created_at
                ],
                'abilities' => $this->getUserAbilities($user->role)
            ]
        ]);
    }

    /**
     * Get user abilities based on role
     */
    private function getUserAbilities(string $role): array
    {
        return match($role) {
            'developer' => [
                'user:create', 'user:read', 'user:update', 'user:delete',
                'category:create', 'category:read', 'category:update', 'category:delete',
                'product:create', 'product:read', 'product:update', 'product:delete',
                'transaction:create', 'transaction:read', 'transaction:update', 'transaction:delete',
                'payment-method:create', 'payment-method:read', 'payment-method:update', 'payment-method:delete',
                'report:read', 'system:admin'
            ],
            'manager' => [
                'user:create', 'user:read', 'user:update',
                'category:create', 'category:read', 'category:update', 'category:delete',
                'product:create', 'product:read', 'product:update', 'product:delete',
                'transaction:create', 'transaction:read', 'transaction:update',
                'payment-method:read', 'payment-method:update',
                'report:read'
            ],
            'cashier' => [
                'product:read',
                'transaction:create', 'transaction:read',
                'payment-method:read'
            ],
            default => []
        };
    }
}
