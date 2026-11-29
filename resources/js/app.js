import './bootstrap';
import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';

const pages = import.meta.glob('./Pages/**/*.vue');

createInertiaApp({
	page: JSON.parse(document.getElementById('app')?.dataset.page || '{}'),
	resolve: (name) => {
		const page = pages[`./Pages/${name}.vue`];
		if (!page) {
			throw new Error(`Page not found: ${name}`);
		}
		return page().then((module) => module.default);
	},
	setup({ el, App, props, plugin }) {
		createApp({ render: () => h(App, props) }).use(plugin).mount(el);
	},
});
