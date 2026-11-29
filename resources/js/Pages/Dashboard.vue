<script setup>
import { router } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    recentPosts: Array,
});

const logout = () => router.post('/logout');
</script>

<template>
    <main class="dashboard-page">
        <header class="dashboard-nav">
            <a class="wordmark" href="/">
                <span class="wordmark-icon" aria-hidden="true">rk</span>
                <span>ruang<span class="wordmark-accent">kode</span></span>
            </a>
            <button class="dashboard-logout" type="button" @click="logout">Keluar <span aria-hidden="true">↗</span></button>
        </header>

        <section class="dashboard-content">
            <p class="section-kicker">RUANG KERJAMU</p>
            <h1 class="dashboard-heading">Senang melihatmu kembali.</h1>
            <p class="dashboard-intro">Lanjutkan perjalanan belajarmu dari sini.</p>

            <div class="dashboard-stats" aria-label="Ringkasan aktivitas">
                <div><span>{{ stats.posts }}</span><small>Catatan</small></div>
                <div><span>{{ stats.ebooks }}</span><small>E-book</small></div>
                <div><span>{{ stats.tutorials }}</span><small>Tutorial</small></div>
            </div>

            <section class="dashboard-recent">
                <div class="dashboard-section-heading">
                    <h2>Catatan terbaru</h2>
                    <a href="/posts">Lihat semua <span aria-hidden="true">↗</span></a>
                </div>
                <p v-if="recentPosts.length === 0" class="dashboard-empty">Belum ada catatan. Mulai dengan menuliskan ide pertamamu.</p>
                <a v-for="post in recentPosts" :key="post.id" class="dashboard-post" :href="`/posts/${post.id}`">
                    <span>{{ post.title }}</span>
                    <span aria-hidden="true">↗</span>
                </a>
            </section>
        </section>
    </main>
</template>