<template>
    <div class="bg-gray-200 h-15 flex items-center justify-center text-center">
        <div>
            <h1 class="text-2xl font-bold">{{ title }}</h1>
            <p v-if="subtitle" class="text-sm text-gray-600">{{ subtitle }}</p>
        </div>
    </div>
</template>

<script setup>
defineProps({
    title: {
        type: String,
        required: true,
    },
    subtitle: {
        type: String,
        default: '',
    },
});
</script>

<style scoped>
.h-15 {
    height: 60px;
}
</style>