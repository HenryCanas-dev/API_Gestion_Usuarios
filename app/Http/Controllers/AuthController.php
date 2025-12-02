<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // POST /api/login
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response(['message' => 'Credenciales incorrectas'], 401);
        }

        // Token expira en 5 minutos
        $token = $user->createToken('api-token', ['*'], now()->addMinutes(5));

        return response([
            'token' => $token->plainTextToken,
            'expires_at' => $token->accessToken->expires_at
        ]);
    }

    // POST /api/logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return ['message' => 'Token revocado'];
    }

    public function register(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|string|email|max:255|unique:users,email',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = \App\Models\User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => bcrypt($request->password),
    ]);

    // Generamos el token con Sanctum (expira según config/sanctum.php)
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message'      => 'Usuario creado correctamente',
        'user'         => $user,
        'access_token' => $token,
        'token_type'   => 'Bearer',
    ], 201);
}
}
