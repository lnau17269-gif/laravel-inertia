<script setup>
// Mengimpor fungsi reactive dari Vue 3 untuk membuat objek state yang reaktif
import { reactive } from 'vue';
// Mengimpor objek router dari Inertia.js untuk mengirim permintaan HTTP seperti POST
import { router } from '@inertiajs/vue3';
// Mengimpor komponen layout utama aplikasi
import Layout from '../../Layouts/App.vue';

// Mendefinisikan props yang diterima komponen dari server/Inertia, khususnya pesan error validasi
const props = defineProps({
    errors: Object,
});

// Membuat state reaktif untuk menampung input formulir post baru
const form = reactive({
    // Nilai awal kolom judul post
    title: '',
    // Nilai awal kolom isi/konten post
    content: '',
});

// Fungsi untuk mengirim data formulir ke endpoint '/posts' menggunakan metode POST
const storePost = () => {
    router.post('/posts', form);
};
</script>

<template>
    <!-- Membungkus halaman dengan layout utama aplikasi -->
    <Layout>
        <!-- Kartu pembungkus formulir tanpa border, sudut membulat, dan bayangan halus -->
        <div class="card border-0 rounded shadow-sm">
            <!-- Bagian isi di dalam kartu -->
            <div class="card-body">
                <!-- Judul bagian formulir tambah post -->
                <h4>TAMBAH POST</h4>
                <!-- Garis pemisah horizontal -->
                <hr>
                <!-- Formulir dengan pencegahan reload halaman bawaan lalu memanggil storePost saat disubmit -->
                <form @submit.prevent="storePost">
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
                        <!-- Tombol untuk mengirim formulir -->
                        <button type="submit" class="btn btn-primary btn-md shadow-sm me-2">SIMPAN</button>
                        <!-- Tombol untuk mereset nilai input formulir ke kondisi awal -->
                        <button type="reset" class="btn btn-warning btn-md shadow-sm">RESET</button>
                    </div>
                </form>
            </div>
        </div>
    </Layout>
</template>
