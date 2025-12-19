<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('nama', 'like', "%{$kw}%")
                  ->orWhere('email', 'like', "%{$kw}%")
                  ->orWhere('no_hp', 'like', "%{$kw}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderByDesc('id_users')->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users', 'request'));
    }

    public function show($id_users)
    {
        $user = User::findOrFail($id_users);

        $transaksi = Transaksi::with('detail.servis')
            ->where('id_users', $id_users)
            ->latest()
            ->paginate(10);

        return view('admin.users.show', compact('user', 'transaksi'));
    }

    public function updateRole(Request $request, $id_users)
    {
        $request->validate([
            'role' => 'required|in:customer,admin,super_admin',
        ]);

        $user = User::findOrFail($id_users);
        $user->role = $request->role;
        $user->save();

        return back()->with('success', 'Role user berhasil diubah.');
    }
}
