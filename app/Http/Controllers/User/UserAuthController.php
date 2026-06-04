<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserAuthController extends Controller
{
    public function login()
    {
        return view('frontend.user.auth.login');
    }

    public function loginProcess(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('user.dashboard');
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function register()
    {
        return view('frontend.user.auth.register');
    }

    public function registerProcess(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
        'name' => 'Peminjam',
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);


        return redirect()->route('user.login')->with('success', 'Akun berhasil dibuat');
    }
}
