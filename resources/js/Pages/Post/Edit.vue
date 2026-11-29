<script setup>
// Mengimpor fungsi reactive dari Vue 3 untuk membuat objek state yang reaktif
import { reactive } from 'vue';
// Mengimpor objek router dari Inertia.js untuk mengirim permintaan HTTP seperti PUT
import { router } from '@inertiajs/vue3';
// Mengimpor komponen layout utama aplikasi
import Layout from '../../Layouts/App.vue';

// Mendefinisikan props yang diterima komponen: data post yang diedit dan pesan error validasi
const props = defineProps({
    post: Object,
    errors: Object,
});

// Membuat state reaktif yang diisi awal dengan data title dan content dari props.post
const form = reactive({
    // Mengisi nilai awal judul dari data post yang ada
    title: props.post.title,
    // Mengisi nilai awal konten dari data post yang ada
    content: props.post.content,
});

// Fungsi untuk mengirim perubahan data post ke endpoint '/posts/{id}' menggunakan metode PUT
const updatePost = () => {
    router.put(`/posts/${props.post.id}`, form);
};
</script>

<template>
    <!-- Membungkus halaman dengan layout utama aplikasi -->
    <Layout>
        <!-- Kartu pembungkus formulir tanpa border, sudut membulat, dan bayangan -->
        <div class="card border-0 rounded shadow">
            <!-- Bagian isi di dalam kartu -->
            <div class="card-body">
                <!-- Judul bagian formulir edit post -->
                <h4>EDIT POST</h4>
                <!-- Garis pemisah horizontal -->
                <hr>
                <!-- Formulir dengan pencegahan reload halaman bawaan lalu memanggil updatePost saat disubmit -->
                <form @submit.prevent="updatePost">
                    <!-- Grup input untuk judul post -->
                    <div class="mb-3">
                        <!-- Label input judul post -->
                        <label class="form-label">TITLE POST</label>
                        <!-- Input teks yang terhubung dua arah (two-way binding) ke form.title -->
                        <input type="text" class="form-control" v-model="form.title" placeholder="Masukkan Title Post">
                        <!-- Menampilkan pesan error validasi jika ada error pada field title -->
                        <div v-if="props.errors && props.errors.title" class="mt-2 alert alert-danger">
                            {{ props.errors.title }}
                        </div>
                    </div>

                    <!-- Grup input untuk konten post -->
                    <div class="mb-3">
                        <!-- Label input konten post -->
                        <label class="form-label">CONTENT</label>
                        <!-- Area teks multi-baris yang terhubung dua arah ke form.content -->
                        <textarea class="form-control" rows="5" v-model="form.content" placeholder="Masukkan Content Post"></textarea>
                        <!-- Menampilkan pesan error validasi jika ada error pada field content -->
                        <div v-if="props.errors && props.errors.content" class="mt-2 alert alert-danger">
                            {{ props.errors.content }}
                        </div>
                    </div>

                    <!-- Grup tombol aksi formulir -->
                    <div class="mb-3">
                        <!-- Tombol untuk mengirim pembaruan data post -->
                        <button type="submit" class="btn btn-primary btn-md shadow-sm me-2">UPDATE</button>
                        <!-- Tombol untuk mereset nilai input formul
