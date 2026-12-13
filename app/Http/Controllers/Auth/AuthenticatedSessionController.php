<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
        $request->session()->put('staff.last_activity',now()->timestamp);

        $user = $request->user();
        $destination = match (true) {
            $user->hasRole('admin') || $user->hasRole('Admin') => route('admin.dashboard', absolute: false),
            $user->hasRole('cashier') || $user->hasRole('Cashier') => route('cashier.dashboard', absolute: false),
            $user->hasRole('stock_keeper') || $user->hasRole('Stock Keeper') => route('stock.dashboard', absolute: false),
            default => route('home', absolute: false),
        };

        return redirect()->intended($destination);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
