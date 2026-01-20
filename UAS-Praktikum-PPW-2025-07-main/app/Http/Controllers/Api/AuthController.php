<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    /**
     * Login user and generate token
     */
    public function login(Request $request)
{
    // 1️⃣ Validasi input dasar
    $validated = $request->validate([
        'email' => 'required|string|email',
        'password' => 'required|string',
    ]);

    // 2️⃣ Cek apakah user ada
    $user = User::where('email', $validated['email'])->first();
    if (!$user) {
        return response()->json([
            'message' => 'User not found.'
        ], 404); // 🧩 404: resource tidak ditemukan
    }

    // 3️⃣ Cek password benar/tidak
    if (!Hash::check($validated['password'], $user->password)) {
        return response()->json([
            'message' => 'Incorrect password.'
        ], 401); // 🧩 401: unauthorized / kredensial salah
    }

    // 4️⃣ Jika login berhasil
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Login successful',
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ],
        'access_token' => $token,
        'token_type' => 'Bearer',
    ], 200);
}
    /**
     * 🚪 LOGOUT
     * Hapus token akses saat ini.
     */
    public function logout(Request $request)
    {
        try {
            // Hapus token saat ini
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'message' => 'Logout successful'
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to logout',
                'error' => $e->getMessage()
            ], 500);
        }
    }}
