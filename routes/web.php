<?php

// Mengimpor PostController untuk menangani operasi CRUD pada resource posts
use App\Http\Controllers\PostController;
// Mengimpor controller autentikasi untuk proses login dan logout pengguna
use App\Http\Controllers\Auth\AuthenticatedSessionController;
// Mengimpor controller registrasi untuk proses pendaftaran akun pengguna baru
use App\Http\Controllers\Auth\RegisteredUserController;
// Mengimpor DashboardController untuk menampilkan halaman dashboard
use App\Http\Controllers\DashboardController;
// Mengimpor facade Route untuk mendefinisikan rute aplikasi web
use Illuminate\Support\Facades\Route;
// Mengimpor kelas Inertia untuk merender komponen halaman frontend
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Rute halaman utama ('/') yang merender komponen Inertia 'Home'
Route::get('/', function () {
    return Inertia::render('Home');
});

// Grup rute yang hanya dapat diakses oleh pengguna tamu (belum login) melalui middleware 'guest'
Route::middleware('guest')->group(function () {
    // Menampilkan halaman form login
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    // Memproses pengiriman data login pengguna
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    // Menampilkan halaman form registrasi akun baru
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    // Memproses pengiriman data registrasi akun baru
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

// Grup rute yang hanya dapat diakses oleh pengguna terautentikasi (sudah login) melalui middleware 'auth'
Route::middleware('auth')->group(function () {
    // Menampilkan halaman dashboard utama menggunakan invokable DashboardController
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    // Menampilkan halaman dashboard versi baru melalui method newDashboard pada DashboardController
    Route::get('/dashboard-new', [DashboardController::class, 'newDashboard'])->name('dashboard.new');
    // Memproses logout dan mengakhiri sesi pengguna
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

// Mendaftarkan seluruh rute resource CRUD (index, create, store, show, edit, update, destroy) untuk 'posts' dengan middleware 'auth'
Route::middleware('auth')->resource('posts', PostController::class);

// Rute '/home' yang juga merender komponen Inertia 'Home'
Route::get('/home', function () {
    return Inertia::render('Home');
});
