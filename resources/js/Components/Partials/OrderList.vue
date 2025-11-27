<template>
    <div class="mt-6">
        <div v-if="props.orders.length === 0" class="text-center py-8">
            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10l2 2h12l2-2V7m-2 0H6a2 2 0 00-2 2v5a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2zm0 0V5a2 2 0 00-2-2H6a2 2 0 00-2 2v2m8 0v2" />
            </svg>
            <p class="mt-4 text-lg text-gray-600">Tidak ada pesanan</p>
            <p class="mt-2 text-gray-500">Silakan buat pesanan untuk melihatnya disini.</p>
        </div>
        <div v-else>
            <div v-for="order in props.orders" :key="order.id" class="border rounded-lg p-4 mb-4 cursor-pointer hover:bg-gray-50" @click="$emit('view-order', order)">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-semibold">Order #{{ order.id }}</h3>
                    <span :class="['px-2 py-1 text-xs font-semibold rounded-full', getStatusClass(order.status)]">{{ order.status }}</span>
                </div>
                <p class="text-sm text-gray-600">Tanggal: {{ formatDate(order.created_at) }}</p>
                <p class="text-sm text-gray-600">Total: Rp{{ new Intl.NumberFormat('id-ID').format(order.total_amount) }}</p>
                <div class="mt-2">
                    <h4 class="font-medium">Produk:</h4>
                    <ul>
                        <li v-for="product in order.products" :key="product.id" class="text-sm text-gray-700">
                            {{ product.name }} ({{ product.pivot.quantity }}x) - Rp{{ new Intl.NumberFormat('id-ID').format(product.pivot.price) }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const props = defineProps({
    orders: Array,
});

const emit = defineEmits(['view-order']);

const getStatusClass = (status) => {
    switch (status) {
        case 'pending':
            return 'bg-yellow-100 text-yellow-800';
        case 'completed':
            return 'bg-green-100 text-green-800';
        case 'cancelled':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

const formatDate = (dateString) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
};
</script>