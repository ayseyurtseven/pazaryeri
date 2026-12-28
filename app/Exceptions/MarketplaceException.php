<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

/** Kullanıcıya gösterilebilecek iş kuralı hatası (stok yok, kupon geçersiz vb.). */
class MarketplaceException extends RuntimeException
{
    public function report(): bool
    {
        return true; // Beklenen bir durum, log'a yazma.
    }

    public function render(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json(['message' => $this->getMessage()], 422);
        }

        return back()->withInput()->with('error', $this->getMessage());
    }
}
