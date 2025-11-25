<template>
    <div v-if="recommendations.length > 0">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Direkomendasikan untuk Anda</h2>
        <ProductCarousel>
            <ProductCard v-for="recommendation in recommendations" :key="recommendation.product.id" :product="recommendation.product" class="w-72 flex-shrink-0" />
        </ProductCarousel>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import ProductCard from '@/Components/UI/ProductCard.vue';
import ProductCarousel from '@/Components/UI/ProductCarousel.vue';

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