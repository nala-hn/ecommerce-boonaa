<template>
    <MainLayout>
        <div class="container mx-auto px-4 py-8">
            <h1 class="text-3xl font-bold mb-8 text-center">Checkout</h1>

            <form @submit.prevent="submitOrder">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2">
                        <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
                            <h2 class="text-xl font-semibold mb-4 border-b pb-2">🛒 1. Informasi Pelanggan</h2>
                             <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="name" class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                                    <input type="text" id="name" v-model="form.guest_name" class="w-full px-4 py-2 border rounded-md" required>
                                </div>
                                <div>
                                    <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                                    <input type="email" id="email" v-model="form.guest_email" class="w-full px-4 py-2 border rounded-md" required>
                                </div>
                                <div>
                                    <label for="phone_number" class="block text-gray-700 font-medium mb-2">Nomor Telepon</label>
                                    <input type="tel" id="phone_number" v-model="form.phone_number" class="w-full px-4 py-2 border rounded-md" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
                            <h2 class="text-xl font-semibold mb-4 border-b pb-2">📦 2. Alamat Pengiriman</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="shipping_receiver_name" class="block text-gray-700 font-medium mb-2">Nama Penerima</label>
                                    <input type="text" id="shipping_receiver_name" v-model="form.shipping_receiver_name" class="w-full px-4 py-2 border rounded-md" required>
                                </div>
                                <div>
                                    <label for="shipping_receiver_phone" class="block text-gray-700 font-medium mb-2">No. Telepon Penerima (Opsional)</label>
                                    <input type="tel" id="shipping_receiver_phone" v-model="form.shipping_receiver_phone" class="w-full px-4 py-2 border rounded-md">
                                </div>
                                <div class="md:col-span-2">
                                    <label for="shipping_address" class="block text-gray-700 font-medium mb-2">Alamat Lengkap</label>
                                    <textarea id="shipping_address" v-model="form.shipping_address" rows="3" class="w-full px-4 py-2 border rounded-md" required></textarea>
                                </div>
                                <div>
                                    <label for="shipping_province" class="block text-gray-700 font-medium mb-2">Provinsi</label>
                                    <input type="text" id="shipping_province" v-model="form.shipping_province" class="w-full px-4 py-2 border rounded-md" required>
                                </div>
                                <div>
                                    <label for="shipping_city" class="block text-gray-700 font-medium mb-2">Kota/Kabupaten</label>
                                    <input type="text" id="shipping_city" v-model="form.shipping_city" class="w-full px-4 py-2 border rounded-md" required>
                                </div>
                                <div>
                                    <label for="shipping_district" class="block text-gray-700 font-medium mb-2">Kecamatan</label>
                                    <input type="text" id="shipping_district" v-model="form.shipping_district" class="w-full px-4 py-2 border rounded-md" required>
                                </div>
                                <div>
                                    <label for="shipping_postal_code" class="block text-gray-700 font-medium mb-2">Kode Pos</label>
                                    <input type="text" id="shipping_postal_code" v-model="form.shipping_postal_code" class="w-full px-4 py-2 border rounded-md" required>
                                </div>
                                <div class="md:col-span-2">
                                    <label for="shipping_notes" class="block text-gray-700 font-medium mb-2">Catatan untuk Kurir (Opsional)</label>
                                    <textarea id="shipping_notes" v-model="form.shipping_notes" rows="2" class="w-full px-4 py-2 border rounded-md"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
                            <h2 class="text-xl font-semibold mb-4 border-b pb-2">🚚 3. Metode Pengiriman</h2>
                            <div class="space-y-2">
                                <label v-for="method in shippingMethods" :key="method.id" class="flex items-center p-3 border rounded-md cursor-pointer hover:bg-gray-100">
                                    <input type="radio" v-model="form.shipping_method" :value="method.id" class="form-radio h-5 w-5 text-indigo-600">
                                    <span class="ml-3 text-gray-700">{{ method.name }} ({{ formatCurrency(method.cost) }}) - Estimasi {{ method.estimation }}</span>
                                </label>
                            </div>
                        </div>

                        <div class="p-6 bg-white rounded-lg shadow-md">
                             <h2 class="text-xl font-semibold mb-4 border-b pb-2">💳 4. Metode Pembayaran</h2>
                            <div class="space-y-2">
                                <label v-for="method in paymentMethods" :key="method.id" class="flex items-center p-3 border rounded-md cursor-pointer hover:bg-gray-100">
                                    <input type="radio" v-model="form.payment_method" :value="method.id" class="form-radio h-5 w-5 text-indigo-600">
                                    <span class="ml-3 text-gray-700">{{ method.name }}</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-1">
                        <div class="sticky top-24">
                            <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
                                <h2 class="text-xl font-semibold mb-4 border-b pb-2">🛍️ 5. Ringkasan Pesanan</h2>
                                <div v-if="cartStore.items.length > 0">
                                    <div v-for="item in cartStore.items" :key="item.product.id" class="flex justify-between items-center mb-3">
                                        <span>{{ item.product.name }} <small>x{{ item.quantity }}</small></span>
                                        <span>{{ formatCurrency(item.price * item.quantity) }}</span>
                                    </div>
                                    <hr class="my-3">
                                    <div class="flex justify-between font-medium">
                                        <span>Subtotal</span>
                                        <span>{{ formatCurrency(cartStore.cartTotal) }}</span>
                                    </div>
                                    <div class="flex justify-between font-medium">
                                        <span>Ongkir</span>
                                        <span>{{ formatCurrency(shippingCost) }}</span>
                                    </div>
                                     <div class="flex justify-between font-bold text-lg mt-3 text-indigo-600">
                                        <span>Total</span>
                                        <span>{{ formatCurrency(totalAmount) }}</span>
                                    </div>
                                </div>
                                <div v-else class="text-gray-500">Keranjang kosong.</div>
                            </div>

                            <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
                                <h2 class="text-xl font-semibold mb-2">🎁 6. Kode Voucher</h2>
                                <div class="flex">
                                    <input type="text" placeholder="Masukkan kode voucher" class="w-full px-4 py-2 border rounded-l-md">
                                    <button class="bg-indigo-600 text-white px-4 rounded-r-md">Pakai</button>
                                </div>
                            </div>

                             <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
                                <h2 class="text-xl font-semibold mb-2">📑 7. Catatan Tambahan</h2>
                                <textarea v-model="form.notes" rows="2" class="w-full px-4 py-2 border rounded-md" placeholder="Contoh: Bungkus sebagai kado"></textarea>
                            </div>
                            
                            <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
                                <div class="flex items-start mb-4">
                                    <input id="confirm-data" type="checkbox" v-model="agreements.dataCorrect" class="h-4 w-4 text-indigo-600 border-gray-300 rounded mt-1">
                                    <label for="confirm-data" class="ml-2 block text-sm text-gray-900">Data yang saya masukkan sudah benar.</label>
                                </div>
                                <div class="flex items-start">
                                    <input id="confirm-terms" type="checkbox" v-model="agreements.termsAccepted" class="h-4 w-4 text-indigo-600 border-gray-300 rounded mt-1">
                                    <label for="confirm-terms" class="ml-2 block text-sm text-gray-900">Saya menyetujui Syarat & Ketentuan dan Kebijakan Privasi.</label>
                                </div>
                            </div>

                            <button type="submit" :disabled="!isFormValid" class="w-full bg-indigo-600 text-white py-3 rounded-md hover:bg-indigo-700 transition duration-300 disabled:bg-gray-400">
                                Buat Pesanan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <SuccessModal :show="showSuccessModal" @close="closeSuccessModal" />
    </MainLayout>
</template>

<script setup>
import { reactive, computed, watch, defineProps, ref } from 'vue';
import { useCartStore } from '@/Stores/cart';
import MainLayout from '@/Components/Layout/MainLayout.vue';
import SuccessModal from '@/Components/UI/SuccessModal.vue';
import { router, usePage } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
    user: Object,
});

const cartStore = useCartStore();
const page = usePage();
const showSuccessModal = ref(false);

const form = reactive({
    guest_name: props.user?.name || '',
    guest_email: props.user?.email || '',
    phone_number: props.user?.phone_number || '',
    shipping_receiver_name: props.user?.shipping_receiver_name || '',
    shipping_receiver_phone: props.user?.shipping_receiver_phone || '',
    shipping_address: props.user?.shipping_address || '',
    shipping_province: props.user?.shipping_province || '',
    shipping_city: props.user?.shipping_city || '',
    shipping_district: props.user?.shipping_district || '',
    shipping_postal_code: props.user?.shipping_postal_code || '',
    shipping_notes: '',
    shipping_method: 'jne_reg',
    payment_method: 'bank_transfer_bca',
    notes: '',
});

const agreements = reactive({
    dataCorrect: false,
    termsAccepted: false,
});

const shippingMethods = [
    { id: 'jne_reg', name: 'JNE REG', cost: 0, estimation: '2-3 hari' },
    { id: 'jnt_express', name: 'J&T Express', cost: 0, estimation: '2-3 hari' },
    { id: 'sicepat_reg', name: 'Sicepat REG', cost: 0, estimation: '1-2 hari' },
];

const paymentMethods = [
    { id: 'bank_transfer_bca', name: 'Transfer Bank - BCA' },
    { id: 'gopay', name: 'GoPay' },
    { id: 'qris', name: 'QRIS' },
];

const shippingCost = computed(() => {
    const selectedMethod = shippingMethods.find(m => m.id === form.shipping_method);
    return selectedMethod ? selectedMethod.cost : 0;
});

const totalAmount = computed(() => {
    return cartStore.cartTotal + shippingCost.value;
});

const isFormValid = computed(() => {
    return agreements.dataCorrect && agreements.termsAccepted && cartStore.items.length > 0;
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0
    }).format(value);
};

const closeSuccessModal = () => {
    showSuccessModal.value = false;
    router.visit(route('landing'), {
        onSuccess: () => {
            cartStore.clearCart();
        }
    });
};

const submitOrder = async () => {
    const orderData = {
        guest_name: form.guest_name,
        guest_email: form.guest_email,
        phone_number: form.phone_number,
        shipping_receiver_name: form.shipping_receiver_name,
        shipping_receiver_phone: form.shipping_receiver_phone || null,
        shipping_address: form.shipping_address,
        shipping_province: form.shipping_province,
        shipping_city: form.shipping_city,
        shipping_district: form.shipping_district,
        shipping_postal_code: form.shipping_postal_code,
        shipping_notes: form.shipping_notes || null,
        shipping_method: form.shipping_method,
        payment_method: form.payment_method,
        notes: form.notes || null,
        products: cartStore.items.map(item => ({
            product_id: item.product.id,
            quantity: item.quantity,
            price: item.price,
        })),
        subtotal: cartStore.cartTotal,
        shipping_cost: shippingCost.value,
        discount_amount: 0,
        total_amount: totalAmount.value,
    };

    try {
        const response = await axios.post(route('orders.initiatePayment'), orderData);
        const snapToken = response.data.snap_token;

        window.snap.pay(snapToken, {
            onSuccess: function (result) {
                console.log('success', result);
                showSuccessModal.value = true;
            },
            onPending: function (result) {
                console.log('pending', result);
                // Optional: handle pending payment
            },
            onError: function (result) {
                console.log('error', result);
                alert('Pembayaran gagal. Silakan coba lagi.');
            },
            onClose: function () {
                // Optional: handle when user closes the popup without finishing payment
            }
        });
    } catch (error) {
        console.error('Error initiating payment:', error);
        alert('Terjadi kesalahan saat memulai pembayaran. Silakan periksa kembali data Anda.');
    }
};
</script>