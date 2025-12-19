<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsCustomer
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        /** @var User $user */
        $user = Auth::user();

        // role customer saja yang boleh
        if (!$user->isCustomer()) {
            // admin/super_admin kalau nyasar ke halaman customer, lempar ke admin dashboard
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Akses customer hanya untuk role customer.');
            }

            // fallback aman
            return redirect()->route('landing')
                ->with('error', 'Akses ditolak.');
        }

        return $next($request);
    }
}
