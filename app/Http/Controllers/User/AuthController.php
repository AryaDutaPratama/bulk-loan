<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function login()
    {
        return view('frontend.user.auth.login');
    }

    public function process(Request $request)
    {
        $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::guard('web')->attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('user.dashboard');
    }

    return back()->with('error', 'Email atau password salah');
    }

    /* =====================
       GOOGLE LOGIN
    ===================== */
        public function redirectGoogle()
{
    return Socialite::driver('google')->redirect();
}

public function handleGoogle()
{
    try {
        $googleUser = Socialite::driver('google')->user();
    } catch (\Exception $e) {
        return redirect()->route('user.login')
            ->with('error', 'Login Google gagal, silakan coba lagi');
    }

    $user = User::firstOrCreate(
        ['email' => $googleUser->email],
        [
            'name' => $googleUser->name ?? 'Peminjam',
            'google_id' => $googleUser->id,
            'password' => null,
        ]
    );

    Auth::login($user);

    return redirect()->route('user.dashboard');
}

// LOGOUT USER / PEMINJAM
   public function userLogout(Request $request)
{
    Auth::guard('web')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('user.login');
}

}