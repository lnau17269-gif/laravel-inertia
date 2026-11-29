<script setup>
import { router } from '@inertiajs/vue3';

const props = defineProps({
    userName: String,
    stats: Object,
    todayFocus: Object,
    upcomingTasks: Array,
});

const logout = () => router.post('/logout');
</script>

<template>
    <main class="new-dashboard">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-mark">rk</span>
                <span>ruang<span class="brand-accent">kode</span></span>
            </div>

            <nav class="nav-menu">
                <a class="active" href="/dashboard-new">Dashboard</a>
                <a href="/posts">Catatan</a>
                <a href="/dashboard">Ringkas</a>
            </nav>

            <button class="logout-btn" type="button" @click="logout">Keluar</button>
        </aside>

        <section class="content">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Selamat datang</p>
                    <h1>Halo, {{ userName }} 👋</h1>
                </div>
                <div class="topbar-badge">Hari ini</div>
            </header>

            <section class="summary-grid">
                <article class="card highlight">
                    <span class="label">Catatan</span>
                    <strong>{{ stats.posts }}</strong>
                </article>
                <article class="card">
                    <span class="label">E-book</span>
                    <strong>{{ stats.ebooks }}</strong>
                </article>
                <article class="card">
                    <span class="label">Tutorial</span>
                    <strong>{{ stats.tutorials }}</strong>
                </article>
            </section>

            <section class="focus-panel card">
                <p class="eyebrow">Focus hari ini</p>
                <h2>{{ todayFocus.title }}</h2>
                <p>{{ todayFocus.description }}</p>
            </section>

            <section class="task-panel card">
                <div class="card-header">
                    <h3>Jadwal</h3>
                    <a href="/posts">Lihat semua</a>
                </div>
                <ul>
                    <li v-for="task in upcomingTasks" :key="task.title">
                        <span>{{ task.title }}</span>
                        <em>{{ task.time }}</em>
                    </li>
                </ul>
            </section>
        </section>
    </main>
</template>

<style scoped>
:global(body) {
    margin: 0;
    font-family: Inter, 'Segoe UI', sans-serif;
    background: #111827;
    color: #e5e7eb;
}

* { box-sizing: border-box; }

.new-dashboard {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 260px 1fr;
    background: linear-gradient(135deg, #0f172a, #111827 55%, #1f2937);
}

.sidebar {
    padding: 28px 20px;
    border-right: 1px solid rgba(148, 163, 184, 0.18);
    background: rgba(15, 23, 42, 0.78);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.brand {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 700;
    font-size: 1.2rem;
}

.brand-mark {
    width: 32px;
    height: 32px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background: linear-gradient(135deg, #f43f5e, #8b5cf6);
    color: #fff;
    font-size: 0.8rem;
}

.brand-accent { color: #f97316; }

.nav-menu {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 32px;
}

.nav-menu a {
    color: #cbd5e1;
    text-decoration: none;
    padding: 10px 12px;
    border-radius: 10px;
    transition: 0.2s ease;
}

.nav-menu a.active,
.nav-menu a:hover {
    background: rgba(99, 102, 241, 0.18);
    color: #fff;
}

.logout-btn {
    border: 1px solid rgba(248, 113, 113, 0.5);
    background: rgba(239, 68, 68, 0.12);
    color: #fecaca;
    padding: 10px 14px;
    border-radius: 10px;
    cursor: pointer;
}

.content {
    padding: 36px 40px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.eyebrow {
    font-size: 0.75rem;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #94a3b8;
    margin: 0 0 8px;
}

.topbar h1 {
    margin: 0;
    font-size: clamp(2rem, 3vw, 3rem);
}

.topbar-badge {
    background: rgba(52, 211, 153, 0.12);
    color: #a7f3d0;
    border: 1px solid rgba(52, 211, 153, 0.3);
    padding: 8px 12px;
    border-radius: 999px;
    font-size: 0.85rem;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(150px, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.card {
    background: rgba(15, 23, 42, 0.8);
    border: 1px solid rgba(148, 163, 184, 0.12);
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.15);
}

.card.highlight {
    background: linear-gradient(135deg, rgba(244, 63, 94, 0.2), rgba(99, 102, 241, 0.18));
}

.label {
    display: block;
    color: #cbd5e1;
    margin-bottom: 14px;
}

.summary-grid strong {
    font-size: 2rem;
}

.focus-panel h2 {
    margin: 8px 0 10px;
    font-size: clamp(1.4rem, 2vw, 2rem);
}

.focus-panel p {
    margin: 0;
    color: #cbd5e1;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}

.card-header h3 {
    margin: 0;
}

.card-header a {
    color: #a5b4fc;
    text-decoration: none;
}

.task-panel ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: grid;
    gap: 12px;
}

.task-panel li {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 12px;
    background: rgba(15, 23, 42, 0.55);
}

.task-panel em {
    font-style: normal;
    color: #fbbf24;
}

@media (max-width: 820px) {
    .new-dashboard {
        grid-template-columns: 1fr;
    }

    .sidebar {
        border-right: none;
        border-bottom: 1px solid rgba(148, 163, 184, 0.18);
    }

    .summary-grid {
        grid-template-columns: 1fr;
    }

    .content {
        padding: 24px 18px;
    }
}
</style>
