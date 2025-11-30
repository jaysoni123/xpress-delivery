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
       if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.orders.index');
            }
            return redirect()->route('my.deliveries.index');
        }

        // Show login page only when not logged in
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();
        // If admin login → redirect to Admin Orders Dashboard
        
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.orders.index');
        }
    
        // If normal user login → redirect to My Deliveries
        return redirect()->route('my.deliveries.index');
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
