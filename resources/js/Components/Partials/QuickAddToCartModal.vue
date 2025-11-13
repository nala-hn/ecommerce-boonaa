<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-auto p-6 relative">
            <!-- Close Button -->
            <button @click="closeModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <h3 class="text-xl font-semibold mb-4">Tambah Ke Keranjang</h3>

            <div v-if="product" class="flex items-center mb-4">
                <img :src="product.image" :alt="product.name" class="w-20 h-20 object-cover rounded-md mr-4">
                <div>
                    <p class="font-semibold text-lg">{{ product.name }}</p>
                    <p class="text-gray-600 text-sm">{{ product.description }}</p>
                    <p class="font-bold text-gray-900 mt-1">{{ product.price }}</p>
                </div>
            </div>

            <!-- Varian Produk (Placeholder for now) -->
            <div class="mb-4">
                <p class="font-semibold mb-2">Warna</p>
                <div class="flex space-x-2">
                    <!-- Dummy color options -->
                    <button class="w-8 h-8 rounded-full border-2 border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500" style="background-color: #E0BBE4;"></button>
                    <button class="w-8 h-8 rounded-full border-2 border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500" style="background-color: #957DAD;"></button>
                    <button class="w-8 h-8 rounded-full border-2 border-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500" style="background-color: #D291BC;"></button>
                </div>
            </div>

            <!-- Quantity Control -->
            <div class="flex items-center justify-center mb-6">
                <button @click="decrementQuantity" class="px-3 py-1 border rounded-l-md hover:bg-gray-100">-</button>
                <input type="text" :value="quantity" class="w-12 text-center border-t border-b outline-none" readonly>
                <button @click="incrementQuantity" class="px-3 py-1 border rounded-r-md hover:bg-gray-100">+</button>
            </div>

            <button @click="addToCart" class="w-full bg-gray-800 text-white py-2 px-4 rounded-md hover:bg-gray-700 transition duration-300">
                Tambah Ke Keranjang
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    product: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['close', 'add-to-cart']);

const quantity = ref(1);

watch(() => props.show, (newVal) => {
    if (newVal) {
        quantity.value = 1; // Reset quantity when modal opens
    }
});

const incrementQuantity = () => {
    quantity.value++;
};

const decrementQuantity = () => {
    if (quantity.value > 1) {
        quantity.value--;
    }
};

const closeModal = () => {
    emit('close');
};

const addToCart = () => {
    if (props.product) {
        emit('add-to-cart', {
            product: props.product,
            quantity: quantity.value,
            // selectedVariant: selectedVariant.value // Will be added when variant logic is implemented
        });
    }
    closeModal();
};
</script>

<style scoped>
/* Add any specific styles for the modal here */
</style>