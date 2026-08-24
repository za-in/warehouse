<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // --- SELEKSI REDIRECT BERDASARKAN ROLE USER (TANPA INTENDED) ---
        $user = Auth::user();

        if ($user && $user->role === 'supervisor') {
            return redirect()->route('supervisor.index');
        } 
        
        // --- EDIT TAMBAHAN: REDIRECT KHUSUS UNTUK QUALITY CONTROL (QC) ---
        if ($user && $user->role === 'qc') {
            return redirect()->route('qc.index');
        }

        if ($user && $user->role === 'foreman') {
            return redirect()->route('foreman.master_barang');
        } 
        
        if ($user && $user->role === 'operator') {
            return redirect()->route('operator.tugas_penempatan');
        }

        // Default fallback ke halaman rute dashboard utama jika role tidak spesifik
        return redirect()->route('dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Setelah logout, kembalikan ke halaman login utama
        return redirect()->route('login');
    }
}