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
        $user=Auth::user();
        switch ($user->role) {
            case 'student':
                return redirect()->route('student.dashboard.home');
            case 'committee_member':
                return redirect()->route('committee.dashboard.home');
            case 'ethics_member':
                return redirect()->route('ethics.dashboard.home');
            case 'executive':
                return redirect()->route('admin.executive-members.index');
                case 'admin':
                return redirect()->route('admin.dashboard.home');
        }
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
