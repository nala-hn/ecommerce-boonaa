<template>
    <MainLayout>
        <div class="container mx-auto px-4 py-8">
            <h1 class="text-3xl font-bold mb-6">Checkout</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Shipping Information -->
                <div>
                    <h2 class="text-2xl font-semibold mb-4">Informasi Pengiriman</h2>
                    <form @submit.prevent="submitOrder">
                        <div class="mb-4">
                            <label for="name" class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                            <input type="text" id="name" v-model="form.name" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                        </div>
                        <div class="mb-4">
                            <label for="email" class="block text-gray-700 font-medium mb-2">Alamat Email</label>
                            <input type="email" id="email" v-model="form.email" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                        </div>
                        <div class="mb-4">
                            <label for="address" class="block text-gray-700 font-medium mb-2">Alamat Lengkap</label>
                            <textarea id="address" v-model="form.address" rows="4" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required></textarea>
                        </div>
                    </form>
                </div>

                <!-- Order Summary -->
                <div>
                    <h2 class="text-2xl font-semibold mb-4">Ringkasan Pesanan</h2>
                    <div class="border rounded-md p-4 bg-gray-50">
                        <div v-if="cartStore.items.length === 0" class="text-center text-gray-500">
                            Keranjang Anda kosong.
                        </div>
                        <div v-else>
                            <div v-for="item in cartStore.items" :key="item.product.id" class="flex justify-between items-center mb-4 pb-4 border-b">
                                <div>
                                    <p class="font-semibold">{{ item.product.name }}</p>
                                    <p class="text-sm text-gray-600">Jumlah: {{ item.quantity }}</p>
                                </div>
                                <p class="font-semibold">{{ formatCurrency(item.price * item.quantity) }}</p>
                            </div>
                            <div class="flex justify-between items-center font-bold text-lg mt-4">
                                <span>Total</span>
                                <span>{{ formatCurrency(cartStore.cartTotal) }}</span>
                            </div>
                        </div>
                    </div>
                     <button @click="submitOrder" class="w-full mt-6 bg-indigo-600 text-white py-3 rounded-md hover:bg-indigo-700 transition duration-300">
                        Buat Pesanan
                    </button>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { reactive } from 'vue';
import { useCartStore } from '@/Stores/cart';
import MainLayout from '@/Components/Layout/MainLayout.vue';
import { router } from '@inertiajs/vue3';

const cartStore = useCartStore();

const form = reactive({
    name: '',
    email: '',
    address: '',
    products: cartStore.items.map(item => ({
        product_id: item.product.id,
        quantity: item.quantity,
        price: item.price,
    })),
    total_amount: cartStore.cartTotal,
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value);
};

const submitOrder = () => {
    // Di sini Anda akan mengirim data pesanan ke backend
    // Misalnya menggunakan router.post('/orders', form)
    console.log('Order Submitted:', form);
    alert('Pesanan Anda telah dibuat!');

    // Kosongkan keranjang setelah pesanan berhasil
    // cartStore.clearCart();

    // Arahkan ke halaman konfirmasi atau halaman utama
    // router.visit('/');
};

</script>