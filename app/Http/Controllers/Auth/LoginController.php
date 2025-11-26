<?php
// File: app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Tampilkan form login. (Menggunakan lokasi view yang baru)
     */
    public function create(): View
    {
        // View [backend.auth.login] menunjuk ke resources/views/backend/auth/login.blade.php
        return view('backend.auth.login'); 
    }

    /**
     * Handle percobaan autentikasi dan pengalihan RBAC.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();

            // Cek apakah user memiliki permission 'access_backend'
            if ($user->can('access_backend')) {
                // Arahkan ke Dashboard Backend
                return redirect()->intended(route('backend.dashboard'));
            }

            // Arahkan User Biasa ke Halaman Utama Frontend
            return redirect()->intended(route('home')); 
        }

        return back()->withErrors([
            'email' => 'Kredensial yang diberikan tidak cocok dengan catatan kami.',
        ])->onlyInput('email');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}