<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'login_role' => ['required', 'in:admin,user'],
        ]);
        $selectedRole = $credentials['login_role'];
        unset($credentials['login_role']);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Dili husto ang email o password.'])->onlyInput('email', 'login_role');
        }

        $isAdminLogin = $selectedRole === 'admin';
        $userRoleMatchesSelection = $isAdminLogin
            ? Auth::user()->isAdmin()
            : Auth::user()->role === 'Barangay Secretary';
        if (! $userRoleMatchesSelection) {
            Auth::logout();

            return back()->withErrors(['email' => 'Dili motakdo ang gipiling account type sa imong account.'])->onlyInput('email', 'login_role');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
