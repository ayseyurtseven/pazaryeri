<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $plain = $request->bearerToken();
        $token = $plain ? DB::table('api_tokens')->where('token_hash', hash('sha256', $plain))->first() : null;
        $user = $token ? User::query()->whereKey($token->user_id)->first() : null;

        if (! $token || ! $user) {
            return response()->json(['message' => 'Giriş yapmalısın: geçerli bir token gönder.'], 401);
        }

        DB::table('api_tokens')->where('id', $token->id)->update(['last_used_at' => now()]);
        auth()->setUser($user);

        return $next($request);
    }
}
