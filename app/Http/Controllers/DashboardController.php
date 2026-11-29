<?php

// Mendefinisikan namespace controller untuk aplikasi Laravel
namespace App\Http\Controllers;

// Mengimpor kelas Request untuk menangani data permintaan HTTP yang masuk
use Illuminate\Http\Request;
// Mengimpor kelas Inertia untuk merender komponen halaman frontend
use Inertia\Inertia;
// Mengimpor tipe kembalian Response dari Inertia
use Inertia\Response;

// Mendefinisikan kelas DashboardController yang mewarisi Controller dasar
class DashboardController extends Controller
{
    // Method invokable yang dijalankan saat route mengarah langsung ke controller ini
    public function __invoke(Request $request): Response
    {
        // Mengambil objek pengguna yang sedang terautentikasi dari request
        $user = $request->user();

        // Merender komponen halaman Inertia 'Dashboard' beserta data props yang dibutuhkan
        return Inertia::render('Dashboard', [
            // Mengirimkan ringkasan statistik jumlah konten milik pengguna
            'stats' => [
                // Menghitung total posts milik pengguna
                'posts' => $user->posts()->count(),
                // Menghitung total ebooks milik pengguna
                'ebooks' => $user->ebooks()->count(),
                // Menghitung total tutorial sets milik pengguna
                'tutorials' => $user->tutorialSets()->count(),
            ],
            // Mengambil 5 post terbaru milik pengguna dengan kolom id, title, dan created_at saja
            'recentPosts' => $user->posts()->latest()->limit(5)->get(['id', 'title', 'created_at']),
        ]);
    }

    // Method untuk merender tampilan dashboard versi baru
    public function newDashboard(Request $request): Response
    {
        // Mengambil objek pengguna yang sedang terautentikasi dari request
        $user = $request->user();

        // Merender komponen halaman Inertia 'DashboardNew' beserta data props-nya
        return Inertia::render('DashboardNew', [
            // Mengirimkan nama pengguna yang sedang login
            'userName' => $user->name,
            // Mengirimkan statistik jumlah konten milik pengguna
            'stats' => [
                // Menghitung total posts milik pengguna
                'posts' => $user->posts()->count(),
                // Menghitung total ebooks milik pengguna
                'ebooks' => $user->ebooks()->count(),
                // Menghitung total tutorial sets milik pengguna
                'tutorials' => $user->tutorialSets()->count(),
            ],
            // Mengirimkan informasi fokus utama pengguna untuk hari ini
            'todayFocus' => [
                // Judul fokus utama hari ini
                'title' => 'Menyelesaikan modul baru',
                // Deskripsi singkat target fokus hari ini
                'description' => 'Lanjutkan proyek belajar dan revisi catatan hari ini.',
            ],
            // Mengirimkan daftar tugas mendatang beserta estimasi waktunya
            'upcomingTasks' => [
                // Tugas pertama pada pukul 09.00
                ['title' => 'Review materi Laravel', 'time' => '09.00'],
                // Tugas kedua pada pukul 13.30
                ['title' => 'Catat insight hari ini', 'time' => '13.30'],
                // Tugas ketiga pada pukul 16.00
                ['title' => 'Tulis tutorial singkat', 'time' => '16.00'],
            ],
        ]);
    }
}
