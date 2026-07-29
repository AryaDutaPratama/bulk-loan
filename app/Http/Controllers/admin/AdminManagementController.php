<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    // PROTEKSI GANDA: Hanya Super Admin yang boleh mengakses Controller ini!
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = auth('admin')->check() ? auth('admin')->user() : auth()->user();
            if (!$user || $user->role !== 'super_admin') {
                abort(403, 'Akses Ditolak! Hanya Super Admin yang diizinkan mengakses halaman ini.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $admins = Admin::orderBy('role', 'desc')->latest()->get();
        return view('backend.admin_management.index', compact('admins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:30',
            'email'    => 'required|email|unique:admins,email|string|max:50',
            'password' => 'required|min:6',
            'role'     => 'required|in:super_admin,admin'
        ]);

        Admin::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return back()->with('success', 'Akun admin berhasil ditambahkan!');
    }

    public function destroy($admin_id) // Parameter di sini harus $admin_id
    {
        $admin = Admin::findOrFail($admin_id); // Gunakan $admin_id

        $currentUser = auth('admin')->check() ? auth('admin')->id() : auth()->id();

        // Ganti $admin->id menjadi $admin->admin_id
        if ($admin->admin_id == $currentUser) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri!');
        }

        $admin->delete();
        return back()->with('success', 'Akun admin berhasil dihapus!');
    }
}
