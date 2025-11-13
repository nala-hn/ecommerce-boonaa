<template>
    <MainLayout>
        <!-- Hero Section with Carousel -->
        <section class="hero-section mb-12">
            <Carousel :images="carouselImages" />
        </section>

        <div class="container mx-auto px-4">
            <!-- New Drop Section -->
            <section id="new-arrivals" class="new-drop-section mb-12">
                <h2 class="text-3xl font-bold text-center mb-8">New Drop</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <ProductCard v-for="product in newDropProducts" :key="product.id" :product="product" />
                </div>
            </section>

            <!-- Best Sellers Section -->
            <section id="best-sellers" class="best-sellers-section mb-12">
                <h2 class="text-3xl font-bold text-center mb-8">Best Sellers</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <ProductCard v-for="product in bestSellerProducts" :key="product.id" :product="product" />
                </div>
            </section>

            <!-- Shop by Category Section -->
            <section class="shop-by-category-section mb-12">
                <h2 class="text-3xl font-bold text-center mb-8">Shop by Category</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
                    <CategoryCard v-for="category in categories" :key="category.id" :category="category" />
                </div>
            </section>

            <!-- All Products Section -->
            <section class="all-products-section mb-12">
                <h2 class="text-3xl font-bold text-center mb-8">All Products</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <ProductCard v-for="product in allProducts" :key="product.id" :product="product" />
                </div>
                <div class="text-center mt-8">
                    <button class="bg-gray-200 text-gray-800 py-2 px-6 rounded-md hover:bg-gray-300 transition duration-300">
                        Tampilkan Semua
                    </button>
                </div>
            </section>
        </div>
    </MainLayout>
</template>

<script setup>
import MainLayout from '@/Components/Layout/MainLayout.vue';
import Carousel from '@/Components/UI/Carousel.vue';
import ProductCard from '@/Components/UI/ProductCard.vue';
import CategoryCard from '@/Components/UI/CategoryCard.vue';
import { ref, onMounted } from 'vue';
import axios from 'axios'; // Import Axios

// Dummy Data for Carousel (can be fetched from API later if needed)
const carouselImages = ref([
    { src: 'https://via.placeholder.com/1200x600/FFD700/FFFFFF?text=Hero+Image+1', alt: 'Hero Image 1' },
    { src: 'https://via.placeholder.com/1200x600/ADD8E6/000000?text=Hero+Image+2', alt: 'Hero Image 2' },
    { src: 'https://via.placeholder.com/1200x600/90EE90/000000?text=Hero+Image+3', alt: 'Hero Image 3' },
]);

const newDropProducts = ref([]);
const bestSellerProducts = ref([]);
const allProducts = ref([]);
const categories = ref([]);

onMounted(async () => {
    try {
        // Fetch products
        const productsResponse = await axios.get(route('products.index'));
        allProducts.value = productsResponse.data;
        newDropProducts.value = productsResponse.data.slice(0, 7); // Example: first 7 products for new drop
        bestSellerProducts.value = productsResponse.data.slice(3, 10); // Example: some products for best sellers

        // Fetch categories
        const categoriesResponse = await axios.get(route('categories.index'));
        categories.value = categoriesResponse.data;
        console.log('Fetched categories:', categories.value); // Debugging

    } catch (error) {
        console.error('Error fetching data:', error);
    }
});
</script>

<style scoped>
/* Tambahkan styling khusus untuk Landing.vue di sini jika diperlukan */
</style>