<template>
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <Link :href="route('products.show', product.id)">
            <img :src="product.images && product.images.length > 0 ? product.images[0].path : 'https://via.placeholder.com/300'" :alt="product.name" class="w-full h-48 object-cover">
        </Link>
        <div class="p-4">
            <Link :href="route('products.show', product.id)">
                <h3 class="font-semibold text-lg mb-2 truncate">{{ product.name }}</h3>
            </Link>
            <div class="flex justify-between items-center mb-4">
                <div>
                    <span v-if="product.active_discount" class="text-gray-500 line-through mr-2">{{ formatCurrency(product.price) }}</span>
                    <span class="font-bold text-gray-900">{{ formatCurrency(product.discounted_price) }}</span>
                </div>
                <span v-if="product.total_stock === 0" class="text-red-500 text-xs font-semibold">STOK HABIS</span>
            </div>
            <button
                @click="handleBuyClick"
                :disabled="product.total_stock === 0"
                class="w-full bg-gray-800 text-white py-2 px-4 rounded-md hover:bg-gray-700 transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                {{ product.total_stock > 0 ? 'Beli' : 'Stok Habis' }}
            </button>
        </div>
    </div>
</template>

<script setup>
import { inject } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    product: {
        type: Object,
        required: true,
        default: () => ({
            image: 'https://via.placeholder.com/300',
            name: 'Nama Produk',
            description: 'Deskripsi singkat produk.',
            price: 'Rp 0',
            total_stock: 1,
        }),
    },
});

const openQuickAddToCartModal = inject('openQuickAddToCartModal');

const handleBuyClick = () => {
    if (props.product.total_stock > 0) {
        openQuickAddToCartModal(props.product);
    }
};

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value);
};
</script>

<style scoped>
</style>