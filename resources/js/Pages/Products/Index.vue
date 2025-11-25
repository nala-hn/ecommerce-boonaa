<template>
    <MainLayout>
        <div class="container mx-auto px-4 py-8">
            <h1 class="text-3xl font-bold text-center mb-8">Shop All Products</h1>

            <ProductCarousel v-if="products.length > 0">
                <ProductCard v-for="product in products" :key="product.id" :product="product" class="w-72 flex-shrink-0" />
            </ProductCarousel>
            <div v-else class="text-center text-gray-500 text-xl">
                No products found.
            </div>

            <!-- Pagination can be added here later -->
        </div>
    </MainLayout>
</template>

<script setup>
import MainLayout from '@/Components/Layout/MainLayout.vue';
import ProductCard from '@/Components/UI/ProductCard.vue';
import ProductCarousel from '@/Components/UI/ProductCarousel.vue';

const props = defineProps({
    products: {
        type: Array,
        default: () => [],
    },
});
</script>

<style scoped>
/* Add any specific styles for the product index page here */
</style>