<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SHOW FORM
    |--------------------------------------------------------------------------
    */
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (!Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Email atau password salah.',
                ]);
        }

        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | ROLE-BASED REDIRECT (CLEAN FLOW)
        |--------------------------------------------------------------------------
        */

        // ADMIN / SUPER ADMIN
        if ($user->isAdmin()) {
            // admin tidak perlu masuk flow customer
            return redirect()->route('admin.dashboard');
        }

        // CUSTOMER
        // balik ke intended (cart / checkout), fallback ke landing (/)
        return redirect()->intended(route('landing'));
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:6', 'confirmed'],
            'no_hp'                 => ['required', 'string', 'max:50'],
            'alamat'                => ['nullable', 'string'],
        ]);

        $user = User::create([
            'nama'     => $validated['nama'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'customer',
            'no_hp'    => $validated['no_hp'],
            'alamat'   => $validated['alamat'] ?? null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        // Setelah register:
        // - kalau dia register karena mau checkout → balik ke intended
        // - kalau tidak → landing
        return redirect()->intended(route('landing'));
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Logout selalu balik ke landing (bukan ke /login)
        return redirect()->route('landing');
    }
}
