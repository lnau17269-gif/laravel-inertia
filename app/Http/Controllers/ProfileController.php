<?php

// Mendefinisikan namespace controller untuk aplikasi Laravel
namespace App\Http\Controllers;

// Mengimpor form request untuk validasi pembaruan data profil pengguna
use App\Http\Requests\ProfileUpdateRequest;
// Mengimpor kontrak MustVerifyEmail untuk memeriksa kewajiban verifikasi email
use Illuminate\Contracts\Auth\MustVerifyEmail;
// Mengimpor tipe kembalian RedirectResponse untuk pengalihan halaman
use Illuminate\Http\RedirectResponse;
// Mengimpor kelas Request untuk menangani permintaan HTTP
use Illuminate\Http\Request;
// Mengimpor facade Auth untuk mengelola status autentikasi pengguna
use Illuminate\Support\Facades\Auth;
// Mengimpor facade Redirect untuk membuat respon pengalihan URL atau route
use Illuminate\Support\Facades\Redirect;
// Mengimpor kelas Inertia untuk merender komponen halaman frontend
use Inertia\Inertia;
// Mengimpor tipe kembalian Response dari Inertia
use Inertia\Response;

// Mendefinisikan kelas ProfileController untuk mengelola profil dan akun pengguna
class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    // Method untuk menampilkan halaman formulir edit profil pengguna
    public function edit(Request $request): Response
    {
        // Merender halaman Inertia 'Profile/Edit' beserta status verifikasi email dan pesan sesi
        return Inertia::render('Profile/Edit', [
            // Memeriksa apakah model user mengimplementasikan MustVerifyEmail
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            // Mengambil nilai 'status' dari session flash (jika ada)
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    // Method untuk memperbarui informasi profil pengguna yang sedang login
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // Mengisi atribut model user dengan data yang sudah lolos validasi
        $request->user()->fill($request->validated());

        // Jika kolom email diubah dari nilai aslinya, reset status verifikasi email menjadi null
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        // Menyimpan perubahan data user ke database
        $request->user()->save();

        // Mengalihkan kembali ke halaman edit profil
        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    // Method untuk menghapus akun pengguna secara permanen setelah konfirmasi password
    public function destroy(Request $request): RedirectResponse
    {
        // Memvalidasi bahwa password diisi dan cocok dengan password pengguna saat ini
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        // Menyimpan referensi objek user sebelum sesi autentikasi diakhiri
        $user = $request->user();

        // Mengeluarkan pengguna dari sesi autentikasi aktif
        Auth::logout();

        // Menghapus data akun pengguna dari database
        $user->delete();

        // Menganulirkan sesi saat ini agar tidak bisa digunakan kembali
        $request->session()->invalidate();
        // Membuat ulang token CSRF demi keamanan sesi baru
        $request->session()->regenerateToken();

        // Mengalihkan pengguna ke halaman utama ('/')
        return Redirect::to('/');
    }
}
