<template>
    <div class="bg-white rounded-lg shadow-md overflow-hidden group relative">
        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all duration-300 z-10"></div>
        <div class="absolute inset-0 flex items-center justify-center gap-x-4 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <Link :href="route('products.show', product.id)" class="bg-white p-2 rounded-full shadow-md hover:bg-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </Link>
            <button @click="addToWishlist" class="bg-white p-2 rounded-full shadow-md hover:bg-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
            </button>
        </div>
        <Link :href="route('products.show', product.id)">
            <img :src="product.images && product.images.length > 0 ? product.images[0].path : 'https://via.placeholder.com/300'" :alt="product.name" class="w-full h-72 object-cover">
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
import { inject, ref } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import axios from 'axios';

const showNotification = ref(false);
const notificationMessage = ref('');

const page = usePage();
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

const addToWishlist = async () => {
    if (!page.props.auth.user) {
        router.visit(route('account'));
        return;
    }
    try {
        await axios.post(route('wishlist.store'), {
            product_id: props.product.id,
        });
        notificationMessage.value = 'Produk ditambahkan ke wishlist!';
        showNotification.value = true;
        setTimeout(() => showNotification.value = false, 3000);
    } catch (error) {
        console.error("Gagal menambahkan ke wishlist:", error);
        notificationMessage.value = 'Gagal menambahkan ke wishlist.';
        showNotification.value = true;
        setTimeout(() => showNotification.value = false, 3000);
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