<template>
    <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
        <div class="flex items-center mb-4">
            <img :src="paymentMethodImage" alt="Payment Method" class="w-16 h-16 mr-4">
            <h2 class="text-xl font-semibold">Metode Pembayaran</h2>
        </div>
        <div class="space-y-2">
            <label v-for="method in paymentMethods" :key="method.id" class="flex items-center p-3 border rounded-md cursor-pointer hover:bg-gray-100">
                <input type="radio" v-model="form.payment_method" :value="method.id" class="form-radio h-5 w-5 text-pink-800" @change="updateStore">
                <span class="ml-3 text-gray-700">{{ method.name }}</span>
            </label>
        </div>
        <div class="flex justify-between mt-6">
            <button @click="prev" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Kembali</button>
            <button v-if="currentStep < totalSteps" @click="next" class="px-6 py-2 bg-pink-800 text-white rounded-md hover:bg-pink-900">Selanjutnya</button>
        </div>
    </div>
</template>

<script setup>
import { reactive, defineEmits, defineProps } from 'vue';
import { useCheckoutStore } from '@/Stores/checkout';
import paymentMethodImage from '../../assets/images/payment-method.svg';

const props = defineProps({
    currentStep: Number,
    totalSteps: Number,
});

const checkoutStore = useCheckoutStore();
const emit = defineEmits(['next', 'prev']);

const form = reactive({
  payment_method: checkoutStore.form.payment_method,
});

const paymentMethods = [
    { id: 'bank_transfer_bca', name: 'Transfer Bank - BCA' },
    { id: 'gopay', name: 'GoPay' },
    { id: 'qris', name: 'QRIS' },
];

const updateStore = () => {
  checkoutStore.updateFormData(form);
};

const next = () => {
    updateStore();
    emit('next');
}

const prev = () => {
    updateStore();
    emit('prev');
}
</script>