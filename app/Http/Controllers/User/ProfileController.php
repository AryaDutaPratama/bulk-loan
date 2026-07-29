<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('frontend.user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // PENTING: Unique email perlu mengecualikan user_id yang sedang login.
        // Format: unique:table,column,ignore_id,id_column
        $request->validate([
            'name'         => 'required|string|max:30',
            'email'        => 'required|email|max:60|unique:users,email,' . $user->user_id . ',user_id',
            'no_identitas' => 'nullable|string|max:30',
            'instansi'     => 'nullable|string|max:60',
            'no_hp'        => 'nullable|string|max:20',
            'alamat'       => 'nullable|string',
        ]);

        $user->update([
            'name'         => $request->name,
            'email'        => $request->email,
            'no_identitas' => $request->no_identitas,
            'instansi'     => $request->instansi,
            'no_hp'        => $request->no_hp,
            'alamat'       => $request->alamat,
        ]);

        return back()->with('success_profile', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        // Hash::check tetap berfungsi normal dengan instance user yang aktif
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error_password', 'Password lama tidak sesuai!');
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('success_password', 'Password berhasil diubah!');
    }
}