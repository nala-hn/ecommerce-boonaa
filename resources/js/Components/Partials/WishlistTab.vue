<template>
    <div class="mt-6">
        <div v-if="wishlistItems.length === 0" class="text-center py-8">
            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
            <p class="mt-4 text-lg text-gray-600">Wishlist kamu kosong</p>
            <p class="mt-2 text-gray-500">Tambahkan produk favoritmu ke wishlist untuk menyimpannya nanti.</p>
        </div>
        <div v-else>
            <ProductCarousel>
                <ProductCard v-for="item in wishlistItems" :key="item.id" :product="item.product" class="w-72 flex-shrink-0" />
            </ProductCarousel>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import ProductCard from '@/Components/UI/ProductCard.vue';
import ProductCarousel from '@/Components/UI/ProductCarousel.vue';
import axios from 'axios';

const wishlistItems = ref([]);

const fetchWishlist = async () => {
    try {
        const response = await axios.get(route('wishlist.index'));
        wishlistItems.value = response.data;
    } catch (error) {
        console.error('Failed to fetch wishlist:', error);
    }
};

onMounted(() => {
    fetchWishlist();
});
</script>