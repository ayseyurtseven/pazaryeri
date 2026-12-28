<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadCount(['orders', 'favorites', 'addresses', 'unreadNotifications']);

        return view('account.index', ['user' => $user]);
    }

    /** Girişten sonra role göre yönlendirme. */
    public function dashboard(Request $request): RedirectResponse
    {
        return redirect()->route(match ($request->user()->role) {
            UserRole::Admin => 'admin.index',
            UserRole::Seller => 'seller.dashboard',
            UserRole::Customer => 'account.index',
        });
    }

    public function notifications(Request $request): View
    {
        $notifications = $request->user()->notifications()->paginate(20);
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return view('account.notifications', ['notifications' => $notifications]);
    }
}
