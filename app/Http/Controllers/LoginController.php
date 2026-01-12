<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Invalid credentials',
            ]);
        }

        $user = auth()->user();

        return match ($user->role) {
            'donor' => redirect('/donor/dashboard'),
            'recipient' => redirect('/recipient/dashboard'),
            'admin' => redirect('/admin/dashboard'),
            default => abort(403),
        };
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
