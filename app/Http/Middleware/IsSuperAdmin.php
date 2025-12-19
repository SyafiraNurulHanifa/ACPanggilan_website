<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsSuperAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Aksi ini hanya untuk Super Admin.');
        }

        return $next($request);
    }
}
