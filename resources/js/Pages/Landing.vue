<template>
    <MainLayout>
         <Head title="Boonaa.id fashion center number 1" />
        <section class="hero-section mb-8">
            <Carousel :images="carouselImages" />
        </section>

        <div class="bg-pink-900 mb-24">
            <img :src="header" alt="header" />
        </div>

        <div class="container mx-auto px-4">
            <section id="new-arrivals" class="new-drop-section mb-12">
                <h2 class="text-3xl font-bold text-center mb-8">New Drop</h2>
                <ProductCarousel>
                    <ProductCard v-for="product in newDropProducts" :key="product.id" :product="product" class="w-72 flex-shrink-0" />
                </ProductCarousel>
            </section>

            <section id="best-sellers" class="best-sellers-section mb-12">
                <h2 class="text-3xl font-bold text-center mb-8">Best Sellers</h2>
                <ProductCarousel>
                    <ProductCard v-for="product in bestSellerProducts" :key="product.id" :product="product" class="w-72 flex-shrink-0" />
                </ProductCarousel>
            </section>

            <section class="shop-by-category-section mb-12">
                <h2 class="text-3xl font-bold text-center mb-8">Shop by Category</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">
                    <CategoryCard v-for="category in categories" :key="category.id" :category="category" />
                </div>
            </section>

            <section class="all-products-section mb-12">
                <h2 class="text-3xl font-bold text-center mb-8">All Products</h2>
                <ProductCarousel>
                    <ProductCard v-for="product in allProducts" :key="product.id" :product="product" class="w-72 flex-shrink-0" />
                </ProductCarousel>
                <div class="text-center mt-8">
                    <button :href="route('products.index')" class="bg-gray-200 text-gray-800 py-2 px-6 rounded-md hover:bg-gray-300 transition duration-300">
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
import ProductCarousel from '@/Components/UI/ProductCarousel.vue';
import CategoryCard from '@/Components/UI/CategoryCard.vue';
import { ref, computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import hero1 from '@/assets/images/hero1.jpg';
import hero2 from '@/assets/images/hero2.jpg';
import hero3 from '@/assets/images/hero3.jpg';
import header from '@/assets/images/OUR.jpg'

const page = usePage();
const categories = computed(() => page.props.categories);
const products = computed(() => page.props.products);

const carouselImages = ref([
    { src: hero1, alt: 'Hero Image 1' },
    { src: hero2, alt: 'Hero Image 2' },
    { src: hero3, alt: 'Hero Image 3' },
]);

const newDropProducts = computed(() => products.value.slice(0, 7));
const bestSellerProducts = computed(() => products.value.slice(3, 10));
const allProducts = computed(() => products.value);
</script>

<style scoped>
/* Tambahkan styling khusus untuk Landing.vue di sini jika diperlukan */
</style>