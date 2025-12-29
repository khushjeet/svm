<?php

namespace App\Http\Controllers\Teacher\Auth;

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
     **/



    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Prefer intended URL if present; otherwise fallback to role route
        return redirect()->intended($this->fallbackForRole());
    }

    protected function fallbackForRole(): string
    {
        $role = Auth::user()?->role;

        if ($role === 'teachers' || $role === 'teacher') {
            return route('portal.teacher.index');
        }

        if ($role === 'students' || $role === 'student') {
            return route('portal.student_dashboard');
        }

        return route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Destroy an authenticated session.
     */

}
