<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        /** @var User $user */
        $user = Auth::user();

        // admin atau super_admin
        if (!$user->isAdmin()) {
            return redirect()->route('landing')
                ->with('error', 'Anda tidak punya akses ke halaman admin.');
        }

        return $next($request);
    }
}
