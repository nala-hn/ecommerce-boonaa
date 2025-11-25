<template>
    <div>
        <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
            <div class="flex items-center mb-4">
                <img :src="orderSummaryImage" alt="Order Summary" class="w-16 h-16 mr-4">
                <h2 class="text-xl font-semibold">Ringkasan Pesanan</h2>
            </div>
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
                <div class="flex justify-between font-bold text-lg mt-3 text-pink-800">
                    <span>Total</span>
                    <span>{{ formatCurrency(totalAmount) }}</span>
                </div>
            </div>
            <div v-else class="text-gray-500">Keranjang kosong.</div>
        </div>

        <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
            <div class="flex items-center mb-2">
                <img :src="additionalNotesImage" alt="Additional Notes" class="w-16 h-16 mr-4">
                <h2 class="text-xl font-semibold">Catatan Tambahan</h2>
            </div>
            <textarea v-model="form.notes" rows="2" class="w-full px-4 py-2 border rounded-md" placeholder="Contoh: Bungkus sebagai kado" @input="updateStore"></textarea>
        </div>
        
        <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
            <div class="flex items-start mb-4">
                <input id="confirm-data" type="checkbox" v-model="agreements.dataCorrect" class="h-4 w-4 text-pink-800 border-gray-300 ring-pink-800 rounded mt-1" @change="updateAgreements">
                <label for="confirm-data" class="ml-2 block text-sm text-gray-900">Data yang saya masukkan sudah benar.</label>
            </div>
            <div class="flex items-start">
                <input id="confirm-terms" type="checkbox" v-model="agreements.termsAccepted" class="h-4 w-4 text-pink-800 border-gray-300 rounded mt-1" @change="updateAgreements">
                <label for="confirm-terms" class="ml-2 block text-sm text-gray-900">Saya menyetujui Syarat & Ketentuan dan Kebijakan Privasi.</label>
            </div>
        </div>

        <div class="flex justify-between mt-6">
            <button @click="prev" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Kembali</button>
            <button @click="submitOrder" :disabled="!isFormValid" class="w-full bg-pink-800 text-white py-3 rounded-md hover:bg-pink-900 transition duration-300 disabled:bg-gray-400">
                Buat Pesanan
            </button>
        </div>
    </div>
</template>

<script setup>
import { reactive, computed, defineEmits } from 'vue';
import { useCheckoutStore } from '@/Stores/checkout';
import { useCartStore } from '@/Stores/cart';
import orderSummaryImage from '@/assets/images/orders-summary.svg';
import additionalNotesImage from '@/assets/images/additional-notes.png';

const checkoutStore = useCheckoutStore();
const cartStore = useCartStore();
const emit = defineEmits(['prev', 'submit']);

const form = reactive({
  notes: checkoutStore.form.notes,
});

const agreements = reactive({
    dataCorrect: checkoutStore.agreements.dataCorrect,
    termsAccepted: checkoutStore.agreements.termsAccepted,
});

const shippingMethods = [
    { id: 'jne_reg', name: 'JNE REG', cost: 0, estimation: '2-3 hari' },
    { id: 'jnt_express', name: 'J&T Express', cost: 0, estimation: '2-3 hari' },
    { id: 'sicepat_reg', name: 'Sicepat REG', cost: 0, estimation: '1-2 hari' },
];

const shippingCost = computed(() => {
    const selectedMethod = shippingMethods.find(m => m.id === checkoutStore.form.shipping_method);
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

const updateStore = () => {
  checkoutStore.updateFormData(form);
};

const updateAgreements = () => {
    checkoutStore.updateAgreements(agreements);
}

const prev = () => {
    updateStore();
    emit('prev');
}

const submitOrder = () => {
    updateStore();
    updateAgreements();
    emit('submit');
}

</script>