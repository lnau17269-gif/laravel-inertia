<script setup>
import { reactive } from 'vue';
import { router } from '@inertiajs/vue3';
import Layout from '../../Layouts/App.vue';

const props = defineProps({
    post: Object,
    errors: Object,
});

const form = reactive({
    title: props.post.title,
    content: props.post.content,
});

const updatePost = () => {
    router.put(`/posts/${props.post.id}`, form);
};
</script>

<template>
    <Layout>
        <div class="card border-0 rounded shadow">
            <div class="card-body">
                <h4>EDIT POST</h4>
                <hr>
                <form @submit.prevent="updatePost">
                    <div class="mb-3">
                        <label class="form-label">TITLE POST</label>
                        <input type="text" class="form-control" v-model="form.title" placeholder="Masukkan Title Post">
                        <div v-if="props.errors && props.errors.title" class="mt-2 alert alert-danger">
                            {{ props.errors.title }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">CONTENT</label>
                        <textarea class="form-control" rows="5" v-model="form.content" placeholder="Masukkan Content Post"></textarea>
                        <div v-if="props.errors && props.errors.content" class="mt-2 alert alert-danger">
                            {{ props.errors.content }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary btn-md shadow-sm me-2">UPDATE</button>
                        <button type="reset" class="btn btn-warning btn-md shadow-sm">RESET</button>
                    </div>
                </form>
            </div>
        </div>
    </Layout>
</template>
