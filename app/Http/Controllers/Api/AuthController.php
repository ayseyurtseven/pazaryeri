<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $user = User::query()->where('email', Str::lower($data['email']))->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'E-posta veya şifre hatalı.'], 422);
        }
        if ($user->two_factor_confirmed_at) {
            return response()->json(['message' => 'İki aşamalı doğrulama açık hesaplar API ile giriş yapamaz.'], 403);
        }

        $plain = Str::random(64);
        DB::table('api_tokens')->insert([
            'user_id' => $user->id,
            'name' => 'ARMA API',
            'token_hash' => hash('sha256', $plain),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['token' => $plain, 'token_type' => 'Bearer', 'user' => $this->userData($user)]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->userData($request->user())]);
    }

    public function logout(Request $request): JsonResponse
    {
        DB::table('api_tokens')->where('token_hash', hash('sha256', (string) $request->bearerToken()))->delete();

        return response()->json(['message' => 'Çıkış yapıldı.']);
    }

    /** @return array<string, mixed> */
    private function userData(User $user): array
    {
        return ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $user->role->value];
    }
}
