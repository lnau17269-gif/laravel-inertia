<?php

// Mendefinisikan namespace controller untuk aplikasi Laravel
namespace App\Http\Controllers;

// Mengimpor kelas Request untuk menangani data permintaan HTTP yang masuk
use Illuminate\Http\Request;
// Mengimpor facade DB untuk berinteraksi langsung dengan koneksi database
use Illuminate\Support\Facades\DB;
// Mengimpor facade Schema untuk memeriksa struktur dan keberadaan tabel database
use Illuminate\Support\Facades\Schema;
// Mengimpor kelas Inertia untuk merender komponen halaman frontend
use Inertia\Inertia;
// Mengimpor tipe kembalian Response dari Inertia
use Inertia\Response;

// Mendefinisikan kelas DatabaseController yang mewarisi Controller dasar
class DatabaseController extends Controller
{
    // Method invokable yang otomatis dijalankan saat controller dipanggil sebagai fungsi/route tunggal
    public function __invoke(Request $request): Response
    {
        // Mengambil instance koneksi database aktif saat ini
        $connection = DB::connection();
        // Memastikan koneksi ke database berhasil dengan memicu inisialisasi objek PDO
        $connection->getPdo();
        // Mengambil objek pengguna yang sedang terautentikasi dari request
        $user = $request->user();
        // Menyusun daftar konfigurasi tabel beserta label dan jumlah data milik pengguna
        $tables = [
            // Data metadata dan jumlah record posts milik user
            ['name' => 'posts', 'label' => 'Posts', 'count' => $user->posts()->count()],
            // Data metadata dan jumlah record ebooks milik user
            ['name' => 'ebooks', 'label' => 'Ebook', 'count' => $user->ebooks()->count()],
            // Data metadata dan jumlah record tutorial_sets milik user
            ['name' => 'tutorial_sets', 'label' => 'Tutorial Set', 'count' => $user->tutorialSets()->count()],
        ];

        // Merender halaman Inertia 'Database/Index' dan mengirimkan data props ke frontend
        return Inertia::render('Database/Index', [
            // Mengirimkan nama driver database yang digunakan (misalnya mysql, pgsql, sqlite)
            'driver' => $connection->getDriverName(),
            // Memetakan setiap elemen $tables untuk menambahkan status ketersediaan tabel di database
            'tables' => array_map(fn (array $table) => [
                // Menyalin seluruh pasangan kunci-nilai yang sudah ada pada array $table
                ...$table,
                // Memeriksa apakah tabel dengan nama tersebut ada di skema database
                'available' => Schema::hasTable($table['name']),
            ], $tables),
        ]);
    }
}
