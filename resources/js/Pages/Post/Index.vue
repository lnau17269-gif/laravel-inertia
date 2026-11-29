<script setup>
// Mengimpor Link untuk navigasi Inertia dan router untuk aksi HTTP seperti DELETE
import { Link, router } from '@inertiajs/vue3';
// Mengimpor komponen layout utama aplikasi
import Layout from '../../Layouts/App.vue';

// Mendefinisikan prop posts berupa array data post yang dikirim dari controller
defineProps({
    posts: Array,
});

// Fungsi untuk menghapus post berdasarkan ID setelah mendapat konfirmasi pengguna
const deletePost = (id) => {
    // Menampilkan dialog konfirmasi sebelum mengirim permintaan penghapusan
    if (confirm('Apakah anda yakin ingin menghapus data ini?')) {
        // Mengirim permintaan DELETE ke endpoint '/posts/{id}' melalui Inertia router
        router.delete(`/posts/${id}`);
    }
};
</script>

<template>
    <!-- Membungkus halaman daftar post dengan layout utama aplikasi -->
    <Layout>
        <!-- Wadah utama dengan jarak margin atas -->
        <div class="mt-5">
            <!-- Menampilkan pesan notifikasi sukses dari flash data jika tersedia -->
            <div v-if="$page.props.flash.message" class="alert alert-success" role="alert">
                {{ $page.props.flash.message }}
            </div>

            <!-- Tombol navigasi menuju halaman pembuatan post baru -->
            <div class="mb-3">
                <Link href="/posts/create" class="btn btn-md btn-primary">TAMBAH DATA</Link>
            </div>

            <!-- Kartu pembungkus tabel data post -->
            <div class="card border-0 rounded shadow-sm">
                <!-- Bagian isi kartu -->
                <div class="card-body">
                    <!-- Tabel daftar post -->
                    <table class="table">
                        <!-- Bagian kepala tabel -->
                        <thead>
                            <tr>
                                <!-- Kolom judul post -->
                                <th scope="col">TITLE</th>
                                <!-- Kolom isi/konten post -->
                                <th scope="col">CONTENT</th>
                                <!-- Kolom tombol aksi edit dan hapus -->
                                <th scope="col">ACTIONS</th>
                            </tr>
                        </thead>
                        <!-- Bagian isi tabel yang menampilkan setiap data post -->
                        <tbody>
                            <!-- Melakukan perulangan untuk setiap item post dengan key unik post.id -->
                            <tr v-for="post in posts" :key="post.id">
                                <!-- Menampilkan judul post -->
                                <td>{{ post.title }}</td>
                                <!-- Menampilkan konten post -->
                                <td>{{ post.content }}</td>
                                <!-- Kolom aksi yang disejajarkan ke tengah -->
                                <td class="text-center">
                                    <!-- Tautan menuju halaman edit sesuai ID post -->
                                    <Link :href="`/posts/${post.id}/edit`" class="btn btn-sm btn-primary me-2">EDIT</Link>
                                    <!-- Tombol hapus yang memanggil deletePost dengan ID post saat diklik -->
                                    <button @click.prevent="deletePost(post.id)" class="btn btn-sm btn-danger">DELETE</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </Layout>
</template>
