<template>
    <div :class="['fixed inset-y-0 right-0 max-w-2xl bg-white shadow-lg z-50 transform transition-transform duration-300 ease-in-out', show ? 'translate-x-0' : 'translate-x-full']">
        <div class="flex justify-between items-center p-4">
            <h2 class="text-xl font-semibold">Keranjang Saya</h2>
            <button @click="closeSidebar" class="text-gray-500 hover:text-gray-700">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-12 overflow-y-auto h-[calc(100%-120px)]">
            <div v-if="cartStore.items.length === 0" class="text-center text-gray-500 mt-10">
                Keranjang kosong.
            </div>
            <div v-else>
                <div v-for="item in cartStore.items" :key="item.product.id" class="flex items-center mb-4 border-b pb-4">
                    <img :src="item.variant.path" :alt="item.product.name" class="w-24 h-24 object-cover rounded-md mr-4">
                    <div class="flex-grow">
                        <p class="font-semibold">{{ item.product.name }}</p>
                        <p class="text-gray-600 text-sm">Warna: {{ item.variant.color }}</p>
                        <div class="flex items-center text-sm text-gray-600">
                            Jumlah:
                            <button @click="updateQuantity(item.product.id, item.quantity - 1)" :disabled="item.quantity <= 1" class="px-2 py-1 border rounded-md ml-2">-</button>
                            <span class="px-3">{{ item.quantity }}</span>
                            <button @click="updateQuantity(item.product.id, item.quantity + 1)" class="px-2 py-1 border rounded-md">+</button>
                        </div>
                        <p class="font-bold text-gray-900 mt-2">{{ formatCurrency(item.price * item.quantity) }}</p>
                    </div>
                    <div class="flex flex-col items-end">
                        <button @click="removeItem(item.product.id)" class="text-red-500 hover:text-red-700 text-sm mb-4">Hapus</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-0 w-full p-4 border-t bg-white">
            <div class="flex justify-between items-center mb-4">
                <span class="font-semibold text-lg">Total:</span>
                <span class="font-bold text-lg">{{ formatCurrency(cartStore.cartTotal) }}</span>
            </div>
            <button @click="checkout" class="w-full bg-pink-800 text-white py-3 rounded-md hover:bg-pink-900 transition duration-300">
                Checkout
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useCartStore } from '@/Stores/cart';
import { router } from '@inertiajs/vue3'; // Import router for navigation

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['close', 'checkout']);

const cartStore = useCartStore();

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value);
};

const removeItem = (productId) => {
    cartStore.removeItem(productId);
};

const updateQuantity = (productId, newQuantity) => {
    if (newQuantity > 0) {
        cartStore.updateQuantity(productId, newQuantity);
    }
};

const closeSidebar = () => {
    emit('close');
};

const checkout = () => {
    emit('checkout');
};
</script>

<style scoped>
/* Add any specific styles for the sidebar here */
</style>