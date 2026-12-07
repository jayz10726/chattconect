<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function register(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'adult' => 'accepted',
        ]);

        $user = User::create([
            'name' => $d['name'], 'email' => $d['email'], 'password' => $d['password'],
            'role' => 'user',
        ]);

        Auth::login($user);
        $r->session()->regenerate();
        return redirect()->route('inbox');
    }

    public function login(Request $r)
    {
        $d = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::attempt($d, $r->boolean('remember'))) {
            return back()->withErrors(['email' => 'Wrong email or password.'])->onlyInput('email');
        }
        $r->session()->regenerate();
        return redirect()->route('inbox');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('home');
    }
}
