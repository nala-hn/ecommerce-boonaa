<template>
    <div class="bg-white rounded-md shadow-md overflow-hidden">
        <div class="group relative">
            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all duration-300 z-10"></div>
            <div class="absolute inset-0 flex items-center justify-center gap-x-4 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <Link :href="route('products.show', product.id)" class="bg-white p-2 rounded-full shadow-md hover:bg-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </Link>
                <button @click="toggleWishlist" class="bg-white p-2 rounded-full shadow-md hover:bg-gray-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" :class="isWishlisted ? 'text-red-500' : 'text-gray-800'" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L12 8.343l3.172-3.171a4 4 0 115.656 5.656L12 19.657l-8.828-8.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
            <Link :href="route('products.show', product.id)">
                <img :src="product.images && product.images.length > 0 ? product.images[0].path : 'https://via.placeholder.com/300'" :alt="product.name" class="w-full h-72 object-cover">
            </Link>
        </div>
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
                class="w-full bg-[#F3C0D0] text-white py-2 px-4 rounded-md hover:bg-[#E9C4D0] transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                {{ product.total_stock > 0 ? 'Beli' : 'Stok Habis' }}
            </button>
        </div>
    </div>
</template>

<script setup>
import { inject, ref, computed } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import axios from 'axios';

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
            is_wishlisted: false,
        }),
    },
});

const isWishlisted = ref(props.product.is_wishlisted);

const openQuickAddToCartModal = inject('openQuickAddToCartModal');

const handleBuyClick = () => {
    if (props.product.total_stock > 0) {
        openQuickAddToCartModal(props.product);
    }
};

const toggleWishlist = async () => {
    if (!page.props.auth.user) {
        router.visit(route('account'));
        return;
    }

    try {
        if (isWishlisted.value) {
            // Remove from wishlist
            await axios.delete(route('wishlist.destroy', props.product.id));
            page.props.flash.success = 'Produk dihapus dari wishlist!';
            isWishlisted.value = false;
        } else {
            // Add to wishlist
            await axios.post(route('wishlist.store'), { product_id: props.product.id });
            page.props.flash.success = 'Produk ditambahkan ke wishlist!';
            isWishlisted.value = true;
        }
    } catch (error) {
        page.props.flash.error = 'Terjadi kesalahan.';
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