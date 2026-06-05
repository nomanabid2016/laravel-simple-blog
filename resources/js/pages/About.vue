<script setup>
defineProps({
    title: String,
});
</script>

<template>
    <div>
        <h1>{{ title }}</h1>
        <p>This page is coming from Vue + Inertia.</p>
    </div>
</template>
