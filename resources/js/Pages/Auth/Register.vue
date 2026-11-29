<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/register', {
        onSuccess: () => form.reset(),
        onError: () => form.reset('password', 'password_confirmation'),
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
                <h1>Mulai perjalananmu.</h1>
                <span>Buat akun untuk menyimpan ide, belajar hal baru, dan membangun karya.</span>
            </div>
            <span class="auth-aside-foot">Belajar · Bangun · Bagikan</span>
        </aside>

        <section class="auth-main" aria-labelledby="register-title">
            <div class="auth-form-wrap">
                <a class="back-link" href="/"><span aria-hidden="true">←</span> Kembali ke beranda</a>
                <h2 id="register-title" class="auth-heading">Buat akun.</h2>
                <p class="auth-subtitle">Daftar gratis dan mulai bertumbuh bersama Ruang Kode.</p>

                <form @submit.prevent="submit">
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
                        <p v-if="form.errors.name" id="name-error" class="field-error" role="alert">{{ form.errors.name }}</p>
                    </div>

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
                        <p v-if="form.errors.email" id="email-error" class="field-error" role="alert">{{ form.errors.email }}</p>
                    </div>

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
                        <p v-if="form.errors.password" id="password-error" class="field-error" role="alert">{{ form.errors.password }}</p>
                    </div>

                    <div class="form-field">
                        <label for="password_confirmation">Konfirmasi kata sandi</label>
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            required
                            :aria-invalid="Boolean(form.errors.password_confirmation)"
                            aria-describedby="password-confirmation-error"
                        >
                        <p v-if="form.errors.password_confirmation" id="password-confirmation-error" class="field-error" role="alert">{{ form.errors.password_confirmation }}</p>
                    </div>

                    <button class="submit-button" type="submit" :disabled="form.processing">
                        <span>{{ form.processing ? 'Sedang mendaftar...' : 'Buat akun' }}</span>
                        <span aria-hidden="true">↗</span>
                    </button>
                </form>

                <p class="auth-bottom">Sudah punya akun? <a class="forgot-link" href="/login">Masuk di sini</a></p>
            </div>
        </section>
    </main>
</template>
