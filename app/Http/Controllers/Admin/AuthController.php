<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ], [
            'password.required' => 'Hasło jest wymagane.',
        ]);

        if ($request->password === 'admin123') {
            session(['is_admin' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'password' => 'Nieprawidłowe hasło administratora.',
        ])->withInput();
    }

    public function logout()
    {
        session()->forget('is_admin');
        return redirect()->route('home');
    }
}
