<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'status' => session('status'),
        ]);
    }

    public function store(\App\Http\Requests\Auth\LoginRequest $request): RedirectResponse
    {
        $user = $request->authenticate();

        if (! $user) {
            return back()->withErrors([
                'username' => 'Tên đăng nhập hoặc mật khẩu không chính xác.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $this->logLogin($user, $request);

        return $this->redirectBasedOnRole($user);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function redirectBasedOnRole(User $user): RedirectResponse
    {
        if ($user->hasRole('shipper')) {
            return redirect()->route('pickup.shipper');
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    protected function logLogin(User $user, Request $request): void
    {
        try {
            \DB::table('user_log')->insert([
                'id_user' => $user->id,
                'ip' => $request->ip(),
                'login_session' => Session::getId(),
                'lastlogin' => now(),
                'device' => $request->userAgent(),
                'user_agent' => $request->userAgent(),
                'operation' => 'login',
            ]);
        } catch (\Throwable) {
            // Ignore logging errors silently
        }
    }
}
