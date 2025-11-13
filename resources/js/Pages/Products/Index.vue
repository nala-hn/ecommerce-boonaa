<template>
    <MainLayout>
        <div class="container mx-auto px-4 py-8">
            <h1 class="text-3xl font-bold text-center mb-8">Shop All Products</h1>

            <div v-if="products.length > 0" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <ProductCard v-for="product in products" :key="product.id" :product="product" />
            </div>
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