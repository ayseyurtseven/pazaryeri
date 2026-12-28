<?php

namespace App\Http\Controllers\Seller;

use App\Actions\Sellers\ApplyAsSellerAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\SellerApplicationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user()->isApprovedSeller()) {
            return redirect()->route('seller.dashboard');
        }

        return view('seller.apply', ['seller' => $request->user()->seller]);
    }

    public function store(SellerApplicationRequest $request, ApplyAsSellerAction $action): RedirectResponse
    {
        $action->execute($request->user(), $request->validated());

        return redirect()->route('seller.apply')->with('success', 'Başvurun alındı. Yönetici onaylayınca haber vereceğiz.');
    }
}
