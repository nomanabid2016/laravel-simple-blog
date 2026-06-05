<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    content: '',
});
const submit = () => {
    form.post('/posts');
};
</script>

<template>
    <div>
        <h1>Create Post</h1>
        <form @submit.prevent="submit()">
            <input v-model="form.title" type="text" placeholder="Title" />
            <br /><br />
            <textarea v-model="form.content" placeholder="Content" />
            <button type="submit">
                Save Post
            </button>
        </form>
    </div>
</template>

<style scoped></style>
