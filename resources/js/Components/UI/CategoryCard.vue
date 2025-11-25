<template>
    <Link :href="route('products.index', { category: category.id })" class="relative block bg-white rounded-md shadow-md overflow-hidden group">
        <img :src="imageSrc" :alt="category.name" class="w-full h-96 object-cover transition-transform duration-300 transform group-hover:scale-110" v-if="imageSrc">
        <div v-else class="w-full h-96 bg-gray-200 flex items-center justify-center">
            <span>Image not found</span>
        </div>
        <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <h3 class="text-white text-xl font-bold">{{ category.name }}</h3>
        </div>
    </Link>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    category: {
        type: Object,
        required: true,
    },
});

const imageSrc = ref(null);

onMounted(() => {
    if (props.category.image) {
        try {
            imageSrc.value = new URL(`../../assets/images/${props.category.image}`, import.meta.url).href;
        } catch (e) {
            console.error(`Could not resolve image for category: ${props.category.name}`, e);
            imageSrc.value = 'https://via.placeholder.com/300';
        }
    } else {
        imageSrc.value = 'https://via.placeholder.com/300';
    }
});
</script>

<style scoped>
/* Tambahkan styling khusus untuk CategoryCard.vue di sini jika diperlukan */
</style>