<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AkunPenggunaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        // Ambil data user, filter pencarian mencakup seluruh field profil (Kecuali Null)
        $users = User::when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('no_identitas', 'like', "%{$search}%")
                      ->orWhere('instansi', 'like', "%{$search}%")
                      ->orWhere('no_hp', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10); 

        return view('backend.akun_pengguna.index', compact('users', 'search'));
    }

    public function destroy(User $user)
    {
        // Menghapus akun user beserta datanya dari sistem
        $user->delete();
        return redirect()->route('admin.akun_pengguna.index')
            ->with('success', 'Akun peminjam berhasil dihapus dari sistem.');
    }
}