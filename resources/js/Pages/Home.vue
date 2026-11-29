<template>
    <div class="landing-page">
        <header class="landing-nav">
            <a class="wordmark" href="/" aria-label="Ruang Kode, beranda">
                <span class="wordmark-icon" aria-hidden="true">rk</span>
                <span>ruang<span class="wordmark-accent">kode</span></span>
            </a>
            <nav class="nav-links" aria-label="Navigasi utama">
                <a href="#tentang">Tentang</a>
                <a href="#materi">Materi</a>
                <a href="/login">Masuk</a>
                <a class="nav-login" href="/register">Daftar <span aria-hidden="true">↗</span></a>
            </nav>
        </header>

        <main>
            <section class="hero" aria-labelledby="hero-title">
                <img
                    class="hero-image"
                    src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=2200&q=85"
                    alt="Meja kerja dengan laptop dan perlengkapan untuk belajar dan berkarya"
                >
                <div class="hero-shade"></div>
                <div class="hero-content">
                    <p class="hero-kicker"><span></span> BELAJAR · BANGUN · BAGIKAN</p>
                    <h1 id="hero-title">Ruang Kode</h1>
                    <p class="hero-copy">
                        Tempat ide bertemu keterampilan. Temukan panduan, tutorial, dan inspirasi untuk membuat sesuatu yang berarti.
                    </p>
                    <a class="button-primary" href="/register">Mulai belajar <span aria-hidden="true">↗</span></a>
                </div>
                <p class="hero-index">01 <span>/</span> 03</p>
                <a class="hero-scroll" href="#tentang">GULIR UNTUK MENJELAJAH <span aria-hidden="true">↓</span></a>
            </section>

            <section id="tentang" class="intro-section">
                <p class="section-kicker">01 — RUANG UNTUK BERTUMBUH</p>
                <div class="intro-grid">
                    <h2>Belajar hal baru,<br>lalu buat jadi nyata.</h2>
                    <p>
                        Kemajuan dimulai dari rasa ingin tahu. Kumpulkan wawasan, ikuti langkah demi langkah, dan simpan karya yang kamu bangun di satu tempat.
                    </p>
                </div>
            </section>

            <section id="materi" class="offer-section" aria-label="Materi yang tersedia">
                <a class="offer-item" href="/register">
                    <span class="offer-number">01</span>
                    <span class="offer-title">Baca & temukan</span>
                    <span class="offer-copy">E-book dan catatan pilihan untuk menambah perspektif.</span>
                    <span class="offer-arrow" aria-hidden="true">↗</span>
                </a>
                <a class="offer-item" href="/register">
                    <span class="offer-number">02</span>
                    <span class="offer-title">Ikuti alurnya</span>
                    <span class="offer-copy">Tutorial praktis yang bisa langsung kamu coba.</span>
                    <span class="offer-arrow" aria-hidden="true">↗</span>
                </a>
                <a class="offer-item" href="/register">
                    <span class="offer-number">03</span>
                    <span class="offer-title">Bagikan ide</span>
                    <span class="offer-copy">Catat proses dan tumbuh bersama komunitas.</span>
                    <span class="offer-arrow" aria-hidden="true">↗</span>
                </a>
            </section>
        </main>

        <footer class="landing-footer">
            <a class="wordmark" href="/">
                <span class="wordmark-icon" aria-hidden="true">rk</span>
                <span>ruang<span class="wordmark-accent">kode</span></span>
            </a>
            <span>Mulai dari rasa ingin tahu.</span>
            <a href="/register">Buat akun <span aria-hidden="true">↗</span></a>
        </footer>
    </div>
</template>