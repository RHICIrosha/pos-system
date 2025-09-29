<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users (Manager & Developer only)
     */
    public function index(Request $request): JsonResponse
    {
        $users = User::select(['id', 'name', 'email', 'role', 'is_active', 'last_login_at', 'created_at'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * Store a newly created user (Manager & Developer only)
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => ['required', Rule::in(['developer', 'manager', 'cashier'])],
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        // Only developers can create other developers
        if ($request->role === 'developer' && $request->user()->role !== 'developer') {
            return response()->json([
                'success' => false,
                'message' => 'Only developers can create developer accounts'
            ], 403);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => $request->get('is_active', true)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User created successfully',
            'data' => $user->only(['id', 'name', 'email', 'role', 'is_active', 'created_at'])
        ], 201);
    }

    /**
     * Display the specified user
     */
    public function show(string $id): JsonResponse
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user->only(['id', 'name', 'email', 'role', 'is_active', 'last_login_at', 'created_at'])
        ]);
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'sometimes|string|min:6',
            'role' => ['sometimes', 'required', Rule::in(['developer', 'manager', 'cashier'])],
            'is_active' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        // Role change restrictions
        if ($request->has('role')) {
            // Only developers can change roles to/from developer
            if (($request->role === 'developer' || $user->role === 'developer') && $request->user()->role !== 'developer') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only developers can manage developer accounts'
                ], 403);
            }
        }

        $updateData = [];
        if ($request->has('name')) $updateData['name'] = $request->name;
        if ($request->has('email')) $updateData['email'] = $request->email;
        if ($request->has('password')) $updateData['password'] = Hash::make($request->password);
        if ($request->has('role')) $updateData['role'] = $request->role;
        if ($request->has('is_active')) $updateData['is_active'] = $request->is_active;

        $user->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
            'data' => $user->only(['id', 'name', 'email', 'role', 'is_active', 'last_login_at', 'created_at', 'updated_at'])
        ]);
    }

    /**
     * Remove the specified user (Developer only)
     */
    public function destroy(string $id): JsonResponse
    {
        // Only developers can delete users
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete your own account'
            ], 403);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }
}
