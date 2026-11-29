<script setup>
import { useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <main class="auth-page">
        <aside class="auth-aside">
            <a class="wordmark" href="/" aria-label="Ruang Kode, beranda">
                <span class="wordmark-icon" aria-hidden="true">rk</span>
                <span>ruang<span class="wordmark-accent">kode</span></span>
            </a>
            <div class="auth-aside-copy">
                <p>RUANG UNTUK IDE BESAR</p>
                <h1>Terus belajar.<br>Terus bertumbuh.</h1>
                <span>Semua yang kamu butuhkan untuk mengubah rasa ingin tahu menjadi karya.</span>
            </div>
            <span class="auth-aside-foot">Belajar · Bangun · Bagikan</span>
        </aside>

        <section class="auth-main" aria-labelledby="login-title">
            <div class="auth-form-wrap">
                <a class="back-link" href="/"><span aria-hidden="true">←</span> Kembali ke beranda</a>
                <h2 id="login-title" class="auth-heading">Selamat datang.</h2>
                <p class="auth-subtitle">Masuk untuk melanjutkan perjalanan belajarmu.</p>

                <p v-if="status" class="auth-status" role="status">{{ status }}</p>

                <form @submit.prevent="submit">
                    <div class="form-field">
                        <label for="email">Alamat email</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            autocomplete="username"
                            required
                            autofocus
                            :aria-invalid="Boolean(form.errors.email)"
                            aria-describedby="email-error"
                        >
                        <p v-if="form.errors.email" id="email-error" class="field-error" role="alert">{{ form.errors.email }}</p>
                    </div>

                    <div class="form-field">
                        <label for="password">Kata sandi</label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            autocomplete="current-password"
                            required
                            :aria-invalid="Boolean(form.errors.password)"
                            aria-describedby="password-error"
                        >
                        <p v-if="form.errors.password" id="password-error" class="field-error" role="alert">{{ form.errors.password }}</p>
                    </div>

                    <div class="form-options">
                        <label class="remember-label">
                            <input v-model="form.remember" type="checkbox" name="remember">
                            <span>Ingat saya</span>
                        </label>
                        <a v-if="canResetPassword" class="forgot-link" href="/forgot-password">Lupa kata sandi?</a>
                    </div>

                    <button class="submit-button" type="submit" :disabled="form.processing">
                        <span>{{ form.processing ? 'Sedang masuk...' : 'Masuk ke akun' }}</span>
                        <span aria-hidden="true">↗</span>
                    </button>
                </form>

                <p class="auth-bottom">Dengan masuk, kamu siap melanjutkan belajar dan membangun hal baru.</p>
                <p class="auth-bottom">Belum punya akun? <a class="forgot-link" href="/register">Daftar sekarang</a></p>
            </div>
        </section>
    </main>
</template>