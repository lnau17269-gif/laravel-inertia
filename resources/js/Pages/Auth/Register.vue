<script setup>
// Mengimpor composable useForm dari Inertia.js untuk mengelola state formulir, status pengiriman, dan error validasi
import { useForm } from '@inertiajs/vue3';

// Menginisialisasi objek formulir reaktif untuk pendaftaran akun baru
const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

// Fungsi untuk mengirim data pendaftaran ke '/register' beserta callback sukses dan gagal
const submit = () => {
    form.post('/register', {
        // Mereset seluruh kolom formulir jika pendaftaran berhasil
        onSuccess: () => form.reset(),
        // Mereset kolom kata sandi dan konfirmasi kata sandi jika terjadi error validasi/pengiriman
        onError: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <!-- Wadah utama halaman pendaftaran akun -->
    <main class="auth-page">
        <!-- Panel sisi kiri berisi identitas brand dan ajakan memulai -->
        <aside class="auth-aside">
            <!-- Tautan logo/wordmark menuju halaman beranda -->
            <a class="wordmark" href="/" aria-label="Ruang Kode, beranda">
                <!-- Ikon singkat nama brand -->
                <span class="wordmark-icon" aria-hidden="true">rk</span>
                <!-- Teks nama brand dengan aksen warna pada bagian 'kode' -->
                <span>ruang<span class="wordmark-accent">kode</span></span>
            </a>
            <!-- Teks utama dan deskripsi singkat pada panel samping -->
            <div class="auth-aside-copy">
                <p>RUANG UNTUK IDE BESAR</p>
                <h1>Mulai perjalananmu.</h1>
                <span>Buat akun untuk menyimpan ide, belajar hal baru, dan membangun karya.</span>
            </div>
            <!-- Catatan kaki pada panel samping -->
            <span class="auth-aside-foot">Belajar · Bangun · Bagikan</span>
        </aside>

        <!-- Area utama halaman yang memuat formulir pendaftaran -->
        <section class="auth-main" aria-labelledby="register-title">
            <!-- Pembungkus lebar konten formulir -->
            <div class="auth-form-wrap">
                <!-- Tautan kembali ke halaman beranda -->
                <a class="back-link" href="/"><span aria-hidden="true">←</span> Kembali ke beranda</a>
                <!-- Judul formulir pendaftaran -->
                <h2 id="register-title" class="auth-heading">Buat akun.</h2>
                <!-- Subjudul ajakan mendaftar -->
                <p class="auth-subtitle">Daftar gratis dan mulai bertumbuh bersama Ruang Kode.</p>

                <!-- Formulir pendaftaran dengan pencegahan reload halaman dan pemanggilan fungsi submit -->
                <form @submit.prevent="submit">
                    <!-- Grup input nama lengkap -->
                    <div class="form-field">
                        <label for="name">Nama lengkap</label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            autocomplete="name"
                            required
                            autofocus
                            :aria-invalid="Boolean(form.errors.name)"
                            aria-describedby="name-error"
                        >
                        <!-- Menampilkan pesan error validasi nama lengkap jika ada -->
                        <p v-if="form.errors.name" id="name-error" class="field-error" role="alert">{{ form.errors.name }}</p>
                    </div>

                    <!-- Grup input alamat email -->
                    <div class="form-field">
                        <label for="email">Alamat email</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            autocomplete="username"
                            required
                            :aria-invalid="Boolean(form.errors.email)"
                            aria-describedby="email-error"
                        >
                        <!-- Menampilkan pesan error validasi email jika ada -->
                        <p v-if="form.errors.email" id="email-error" class="field-error" role="alert">{{ form.errors.email }}</p>
                    </div>

                    <!-- Grup input kata sandi -->
                    <div class="form-field">
                        <label for="password">Kata sandi</label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            autocomplete="new-password"
                            required
                            :aria-invalid="Boolean(form.errors.password)"
                            aria-describedby="password-error"
                        >
                        <!-- Menampilkan pesan error validasi kata sandi jika ada -->
                        <p v-if="form.errors.password" id="password-error" class="field-error" role="alert">{{ form.errors.password }}</p>
                    </div>

                    <!-- Grup input
