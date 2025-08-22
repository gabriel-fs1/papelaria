<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
        $request->session()->regenerate();
        return redirect()->intended('perfil');
    }

    return back()->withErrors([
        'email' => 'As credenciais estão incorretas.',
    ])->onlyInput('email');
}

    public function logout()
    {
        Auth::logout();

        return redirect('/');
    }
}
