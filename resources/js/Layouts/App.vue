<script setup>
// Mengimpor komponen Link dari Inertia.js untuk navigasi halaman tanpa memuat ulang penuh browser
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <!-- Elemen pembungkus utama layout komponen Vue -->
    <div>
        <!-- Bilah navigasi atas Bootstrap yang tetap di bagian atas layar dengan latar belakang gelap -->
        <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
            <!-- Wadah konten navbar agar sejajar dengan grid container -->
            <div class="container">
                <!-- Tautan brand/judul utama menuju halaman daftar posts menggunakan Inertia Link -->
                <Link class="navbar-brand" href="/posts">LARAVEL + VUE + INERTIA.JS</Link>
                <!-- Tombol toggle menu navigasi untuk tampilan layar kecil/mobile -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <!-- Ikon garis tiga pada tombol toggle navbar -->
                    <span class="navbar-toggler-icon"></span>
                </button>
                <!-- Wadah menu yang dapat diciutkan atau dibuka pada layar mobile -->
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <!-- Daftar item menu navigasi utama -->
                    <ul class="navbar-nav me-auto mb-2 mb-md-0">
                        <!-- Item menu internal menuju halaman /posts -->
                        <li class="nav-item">
                            <Link class="nav-link" href="/posts">POSTS</Link>
                        </li>
                        <!-- Item menu eksternal menuju halaman ebook di tab baru -->
                        <li class="nav-item">
                            <a class="nav-link" href="https://santrikoding.com/ebook" target="_blank">EBOOK</a>
                        </li>
                        <!-- Item menu eksternal menuju halaman tutorial set di tab baru -->
                        <li class="nav-item">
                            <a class="nav-link" href="https://santrikoding.com/tutorial-set" target="_blank">TUTORIAL SET</a>
                        </li>
                    </ul>
                    <!-- Formulir pencarian di sisi kanan navbar -->
                    <form class="d-flex">
                        <!-- Kolom input pencarian -->
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                        <!-- Tombol submit pencarian -->
                        <button class="btn btn-success" type="submit">Search</button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Area konten utama halaman yang diberi jarak atas agar tidak tertutup fixed navbar -->
        <main class="container mt-5">
            <!-- Slot untuk menyisipkan konten halaman anak yang menggunakan layout ini -->
            <slot />
        </main>
    </div>
</template>

<style scoped>
/* Menambahkan margin atas 100px secara paksa agar konten tidak tertutup navbar tetap */
.mt-5 {
    margin-top: 100px !important;
}
</style>
