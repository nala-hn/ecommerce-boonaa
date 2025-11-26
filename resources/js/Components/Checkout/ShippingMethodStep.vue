<template>
    <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
        <div class="flex items-center mb-4">
            <img :src="shippingMethodImage" alt="Shipping Method" class="w-16 h-16 mr-4">
            <h2 class="text-xl font-semibold">Metode Pengiriman</h2>
        </div>
        <div class="space-y-2">
            <label v-for="method in shippingMethods" :key="method.id" class="flex items-center p-3 border rounded-md cursor-pointer hover:bg-gray-100">
                <input type="radio" v-model="form.shipping_method" :value="method.id" class="form-radio h-5 w-5 text-pink-800" @change="updateStore">
                <span class="ml-3 text-gray-700">{{ method.name }} ({{ formatCurrency(method.cost) }}) - Estimasi {{ method.estimation }}</span>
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
import shippingMethodImage from '../../assets/images/pick-shipping.png';

const props = defineProps({
    currentStep: Number,
    totalSteps: Number,
});

const checkoutStore = useCheckoutStore();
const emit = defineEmits(['next', 'prev']);

const form = reactive({
  shipping_method: checkoutStore.form.shipping_method,
});

const shippingMethods = [
    { id: 'jne_reg', name: 'JNE REG', cost: 0, estimation: '2-3 hari' },
    { id: 'jnt_express', name: 'J&T Express', cost: 0, estimation: '2-3 hari' },
    { id: 'sicepat_reg', name: 'Sicepat REG', cost: 0, estimation: '1-2 hari' },
];

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0
    }).format(value);
};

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