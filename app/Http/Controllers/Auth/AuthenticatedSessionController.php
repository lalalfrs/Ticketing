<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\ActivityLog;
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

        ActivityLog::recordSafe([
            'user_id' => $request->user()?->id,
            'action' => ActivityLog::ACTION_LOGIN,
            'method' => strtoupper($request->method()),
            'route_name' => $request->route()?->getName() ?: 'login',
            'path' => '/'.ltrim($request->path(), '/'),
            'description' => 'Masuk ke portal ERP',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $userId = $request->user()?->id;

        if ($userId !== null) {
            ActivityLog::recordSafe([
                'user_id' => $userId,
                'action' => ActivityLog::ACTION_LOGOUT,
                'method' => strtoupper($request->method()),
                'route_name' => $request->route()?->getName() ?: 'logout',
                'path' => '/'.ltrim($request->path(), '/'),
                'description' => 'Keluar dari portal ERP',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
            ]);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
