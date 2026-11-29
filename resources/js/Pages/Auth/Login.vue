<script setup>
// Mengimpor composable useForm dari Inertia.js untuk mengelola data form, status proses, dan error validasi
import { useForm } from '@inertiajs/vue3';

// Mendefinisikan props yang diterima dari controller: opsi reset password dan pesan status sesi
defineProps({
    canResetPassword: Boolean,
    status: String,
});

// Menginisialisasi objek form reaktif dengan nilai awal email, password, dan remember
const form = useForm({
    email: '',
    password: '',
    remember: false,
});

// Fungsi untuk mengirim data login ke '/login' lalu mereset kolom password saat permintaan selesai
const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <!-- Wadah utama halaman autentikasi -->
    <main class="auth-page">
        <!-- Panel sisi kiri berisi identitas brand dan pesan motivasi -->
        <aside class="auth-aside">
            <!-- Tautan logo/wordmark menuju halaman beranda -->
            <a class="wordmark" href="/" aria-label="Ruang Kode, beranda">
                <!-- Ikon singkat nama brand -->
                <span class="wordmark-icon" aria-hidden="true">rk</span>
                <!-- Teks nama brand dengan aksen warna pada bagian 'kode' -->
                <span>ruang<span class="wordmark-accent">kode</span></span>
            </a>
            <!-- Teks utama dan slogan pada panel samping -->
            <div class="auth-aside-copy">
                <p>RUANG UNTUK IDE BESAR</p>
                <h1>Terus belajar.<br>Terus bertumbuh.</h1>
                <span>Semua yang kamu butuhkan untuk mengubah rasa ingin tahu menjadi karya.</span>
            </div>
            <!-- Catatan kaki pada panel samping -->
            <span class="auth-aside-foot">Belajar · Bangun · Bagikan</span>
        </aside>

        <!-- Area utama halaman yang memuat formulir login -->
        <section class="auth-main" aria-labelledby="login-title">
            <!-- Pembungkus lebar konten formulir -->
            <div class="auth-form-wrap">
                <!-- Tautan kembali ke halaman utama -->
                <a class="back-link" href="/"><span aria-hidden="true">←</span> Kembali ke beranda</a>
                <!-- Judul formulir login -->
                <h2 id="login-title" class="auth-heading">Selamat datang.</h2>
                <!-- Subjudul ajakan masuk -->
                <p class="auth-subtitle">Masuk untuk melanjutkan perjalanan belajarmu.</p>

                <!-- Menampilkan pesan status (misalnya setelah reset password) jika tersedia -->
                <p v-if="status" class="auth-status" role="status">{{ status }}</p>

                <!-- Formulir login dengan pencegahan reload halaman dan pemanggilan fungsi submit -->
                <form @submit.prevent="submit">
                    <!-- Grup input alamat email -->
                    <div class="form-field">
                        <label for="email">Alamat email</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            autocomplete="username"
                            required
                            autofocus
                            :aria-invalid="Boolean(form.
