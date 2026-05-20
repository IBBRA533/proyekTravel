<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        // --- LOGIKA REDIRECT BERDASARKAN ROLE DI SINI ---
        
        // 1. Jika yang login adalah Admin
        if ($user->hasRole('admin')) {
            return redirect()->intended('/admin/dashboard'); 
        }
        
        // 2. Jika yang login adalah Supir (atau Mitra lama)
        // Kita gabungkan agar baik role 'supir' maupun 'mitra' masuk ke dashboard yang sama
        if ($user->hasRole('supir') || $user->hasRole('mitra')) {
            return redirect()->route('mitra.dashboard');
        }

        // 3. Jika yang login adalah Penumpang biasa
        if ($user->hasRole('penumpang')) {
            return redirect()->route('penumpang.dashboard');
        }
        
        // 4. Default / Fallback jika rolenya tidak terdaftar
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
   public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Arahkan kembali ke Landing Page Next.js yang estetik
        return redirect('http://localhost:3000');
    }
}