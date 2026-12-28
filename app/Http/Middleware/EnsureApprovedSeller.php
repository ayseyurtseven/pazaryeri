<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApprovedSeller
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isApprovedSeller() === true, 403, 'Bu sayfa için onaylı satıcı hesabı gerekli.');

        return $next($request);
    }
}
