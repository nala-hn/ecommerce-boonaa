<template>
    <div class="bg-white rounded-lg shadow-md overflow-hidden cursor-pointer hover:shadow-lg transition-shadow duration-300">
        <img :src="imageSrc" :alt="category.name" class="w-full h-96 object-cover" v-if="imageSrc">
        <div v-else class="w-full h-96 bg-gray-200 flex items-center justify-center">
            <span>Image not found</span>
        </div>
        <div class="p-4 text-center">
            <h3 class="font-semibold text-lg">{{ category.name }}</h3>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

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