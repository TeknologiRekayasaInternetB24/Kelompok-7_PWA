<?php

namespace App\Http\Controllers\Asrama;

use App\Http\Controllers\Controller;
use App\Http\Middleware\Asrama\EnsureRole;
use App\Http\Requests\Asrama\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            return redirect(EnsureRole::homeFor(Auth::user()->role));
        }

        return view('asrama.auth.login');
    }

    public function login(LoginRequest $request)
    {
        $cred = ['username' => $request->username, 'password' => $request->password, 'is_active' => true];

        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'Username/NIM atau kata sandi salah, atau akun nonaktif.']);
        }

        $request->session()->regenerate();

        return redirect(EnsureRole::homeFor(Auth::user()->role));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
