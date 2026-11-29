// Mengimpor konfigurasi awal aplikasi seperti Axios dan header CSRF dari bootstrap.js
import './bootstrap';
// Mengimpor fungsi createInertiaApp untuk menginisialisasi aplikasi Inertia.js dengan Vue 3
import { createInertiaApp } from '@inertiajs/vue3';
// Mengimpor fungsi createApp dan h (hyperscript) dari Vue 3
import { createApp, h } from 'vue';

// Memetakan secara dinamis seluruh file komponen halaman (.vue) di dalam folder ./Pages
const pages = import.meta.glob('./Pages/**/*.vue');

// Menginisialisasi aplikasi Inertia.js
createInertiaApp({
	// Mengambil dan mengurai data awal halaman (page object) dari atribut data-page pada elemen #app
	page: JSON.parse(document.getElementById('app')?.dataset.page || '{}'),
	// Menentukan cara memuat komponen halaman berdasarkan nama halaman yang dikirim server
	resolve: (name) => {
		// Mencari fungsi loader komponen halaman sesuai jalur ./Pages/{name}.vue
		const page = pages[`./Pages/${name}.vue`];
		// Melempar error jika komponen halaman tidak ditemukan
		if (!page) {
			throw new Error(`Page not found: ${name}`);
		}
		// Memuat modul secara asinkron dan mengembalikan komponen default-nya
		return page().then((module) => module.default);
	},
	// Mengonfigurasi dan me-mount instance aplikasi Vue ke elemen DOM target
	setup({ el, App, props, plugin }) {
		createApp({ render: () => h(App, props) }).use(plugin).mount(el);
	},
});
