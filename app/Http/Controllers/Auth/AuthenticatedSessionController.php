<?php

// Mendefinisikan namespace controller autentikasi untuk aplikasi Laravel
namespace App\Http\Controllers\Auth;

// Mengimpor Controller dasar aplikasi
use App\Http\Controllers\Controller;
// Mengimpor form request untuk validasi dan autentikasi login pengguna
use App\Http\Requests\Auth\LoginRequest;
// Mengimpor tipe kembalian RedirectResponse untuk pengalihan halaman
use Illuminate\Http\RedirectResponse;
// Mengimpor kelas Request untuk menangani permintaan HTTP
use Illuminate\Http\Request;
// Mengimpor facade Auth untuk mengelola autentikasi dan guard sesi
use Illuminate\Support\Facades\Auth;
// Mengimpor facade Route untuk memeriksa ketersediaan route yang terdaftar
use Illuminate\Support\Facades\Route;
// Mengimpor kelas Inertia untuk merender komponen halaman frontend
use Inertia\Inertia;
// Mengimpor tipe kembalian Response dari Inertia
use Inertia\Response;

// Mendefinisikan kelas AuthenticatedSessionController untuk mengelola sesi login dan logout pengguna
class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    // Method untuk menampilkan halaman formulir login
    public function create(): Response
    {
        // Merender halaman Inertia 'Auth/Login' beserta opsi reset password dan pesan status sesi
        return Inertia::render('Auth/Login', [
            // Memeriksa apakah route 'password.request' tersedia untuk menampilkan tautan lupa password
            'canResetPassword' => Route::has('password.request'),
            // Mengambil nilai 'status' dari session flash (jika ada)
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    // Method untuk memproses permintaan login pengguna
    public function store(LoginRequest $request): RedirectResponse
    {
        // Menjalankan proses autentikasi kredensial pengguna melalui LoginRequest
        $request->authenticate();

        // Membuat ulang ID sesi untuk mencegah serangan session fixation
        $request->session()->regenerate();

        // Mengalihkan ke URL tujuan awal sebelum login atau ke route dashboard jika tidak ada
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    // Method untuk mengakhiri sesi login (logout) pengguna
    public function destroy(Request $request): RedirectResponse
    {
        // Mengeluarkan pengguna dari guard autentikasi 'web'
        Auth::guard('web')->logout();

        // Menganulirkan data sesi saat ini agar tidak dapat digunakan kembali
        $request->session()->invalidate();

        // Membuat ulang token CSRF demi keamanan sesi berikutnya
        $request->session()->regenerateToken();

        // Mengalihkan pengguna kembali ke halaman utama ('/')
        return redirect('/');
    }
}
