<template>
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <img :src="product.images && product.images.length > 0 ? product.images[0].path : 'https://via.placeholder.com/300'" :alt="product.name" class="w-full h-48 object-cover">
        <div class="p-4">
            <h3 class="font-semibold text-lg mb-2 truncate">{{ product.name }}</h3>
            <div class="flex justify-between items-center mb-4">
                <span class="font-bold text-gray-900">{{ product.price }}</span>
                <span v-if="product.stock === 0" class="text-red-500 text-xs font-semibold">STOK HABIS</span>
            </div>
            <button
                @click="handleBuyClick"
                :disabled="product.stock === 0"
                class="w-full bg-gray-800 text-white py-2 px-4 rounded-md hover:bg-gray-700 transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                {{ product.stock > 0 ? 'Beli' : 'Stok Habis' }}
            </button>
        </div>
    </div>
</template>

<script setup>
import { inject } from 'vue';

const props = defineProps({
    product: {
        type: Object,
        required: true,
        default: () => ({
            image: 'https://via.placeholder.com/300', // Revert to original default image
            name: 'Nama Produk',
            description: 'Deskripsi singkat produk.',
            price: 'Rp 0',
            stock: 1,
        }),
    },
});

const openQuickAddToCartModal = inject('openQuickAddToCartModal');

const handleBuyClick = () => {
    if (props.product.stock > 0) {
        openQuickAddToCartModal(props.product);
    }
};
</script>

<style scoped>
/* Tambahkan styling khusus untuk ProductCard.vue di sini jika diperlukan */
</style>