<template>
    <div v-if="recommendations.length > 0">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Direkomendasikan untuk Anda</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
            <ProductCard v-for="recommendation in recommendations" :key="recommendation.product.id" :product="recommendation.product" />
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import ProductCard from '@/Components/UI/ProductCard.vue';

const recommendations = ref([]);

const fetchRecommendations = async () => {
    try {
        const response = await axios.get(route('recommendations.user'));
        recommendations.value = response.data;
    } catch (error) {
        console.error('Failed to fetch user recommendations:', error);
    }
};

onMounted(() => {
    fetchRecommendations();
});
</script>