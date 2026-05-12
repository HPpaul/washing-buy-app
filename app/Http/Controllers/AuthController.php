<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'UserName' => ['required', 'string'],
            'Password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['UserName' => $credentials['UserName'], 'password' => $credentials['Password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('dashboard')->with('success', 'Welcome back to the washing bay dashboard.');
        }

        return back()
            ->withInput($request->only('UserName'))
            ->withErrors(['UserName' => 'The provided credentials are invalid.']);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'UserName' => ['required', 'string', 'max:255', 'unique:users,UserName'],
            'Password' => ['required', 'confirmed', Password::min(8)],
        ]);

        User::create([
            'UserName' => $validated['UserName'],
            'Password' => Hash::make($validated['Password']),
        ]);

        return redirect()->route('login')->with('success', 'Account created. Please sign in.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been signed out.');
    }
}
