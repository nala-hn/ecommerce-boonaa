<template>
    <div class="bg-white rounded-lg shadow-md overflow-hidden cursor-pointer hover:shadow-lg transition-shadow duration-300">
        <img :src="category.image" :alt="category.name" class="w-full h-96 object-cover">
        <div class="p-4 text-center">
            <h3 class="font-semibold text-lg">{{ category.name }}</h3>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    category: {
        type: Object,
        required: true,
        default: () => ({
            image: 'https://via.placeholder.com/300',
            name: 'Nama Kategori',
        }),
    },
});
</script>

<style scoped>
/* Tambahkan styling khusus untuk CategoryCard.vue di sini jika diperlukan */
</style>