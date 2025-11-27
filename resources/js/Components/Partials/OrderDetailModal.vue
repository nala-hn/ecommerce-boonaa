<template>
    <Modal :show="show" @close="close">
        <div class="p-6" v-if="order">
            <h2 class="text-2xl font-bold mb-4">Detail Pesanan #{{ order.id }}</h2>
            <div class="space-y-4">
                <div>
                    <h3 class="font-semibold">Informasi Pesanan</h3>
                    <p><span class="font-medium">Tanggal Pesanan:</span> {{ formatDate(order.created_at) }}</p>
                    <p><span class="font-medium">Status:</span> <span :class="['px-2 py-1 text-xs font-semibold rounded-full', getStatusClass(order.status)]">{{ order.status }}</span></p>
                    <p><span class="font-medium">Total Pembayaran:</span> Rp{{ new Intl.NumberFormat('id-ID').format(order.total_amount) }}</p>
                </div>
                <div>
                    <h3 class="font-semibold">Alamat Pengiriman</h3>
                    <p>{{ order.shipping_receiver_name }}</p>
                    <p>{{ order.shipping_address }}, {{ order.shipping_district }}, {{ order.shipping_city }}, {{ order.shipping_province }}, {{ order.shipping_postal_code }}</p>
                    <p>{{ order.shipping_receiver_phone }}</p>
                </div>
                <div>
                    <h3 class="font-semibold">Produk yang Dipesan</h3>
                    <ul>
                        <li v-for="product in order.products" :key="product.id" class="flex justify-between items-center py-2 border-b">
                            <div>
                                <p class="font-medium">{{ product.name }}</p>
                                <p class="text-sm text-gray-600">{{ product.pivot.quantity }} x Rp{{ new Intl.NumberFormat('id-ID').format(product.pivot.price) }}</p>
                            </div>
                            <p>Rp{{ new Intl.NumberFormat('id-ID').format(product.pivot.quantity * product.pivot.price) }}</p>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="mt-6 flex justify-end">
                <button @click="close" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300">Tutup</button>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import Modal from '@/Components/Modal.vue';

const props = defineProps({
    show: Boolean,
    order: Object,
});

const emit = defineEmits(['close']);

const close = () => {
    emit('close');
};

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