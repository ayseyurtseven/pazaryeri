<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use Illuminate\Support\Facades\DB; use Symfony\Component\HttpFoundation\Response;
class AuthenticateApiToken { public function handle(Request $request, Closure $next): Response { $plain=$request->bearerToken(); if(!$plain) return response()->json(['message'=>'Unauthenticated.'],401); $token=DB::table('api_tokens')->where('token_hash',hash('sha256',$plain))->first(); if(!$token) return response()->json(['message'=>'Invalid token.'],401); $user=\App\Models\User::find($token->user_id); if(!$user) return response()->json(['message'=>'Unauthenticated.'],401); DB::table('api_tokens')->where('id',$token->id)->update(['last_used_at'=>now()]); auth()->setUser($user); return $next($request); } }
