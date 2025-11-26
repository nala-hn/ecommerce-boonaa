<template>
    <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
        <div class="flex items-center mb-4">
            <img :src="shippingAddressImage" alt="Shipping Address" class="w-16 h-16 mr-4">
            <h2 class="text-xl font-semibold">Alamat Pengiriman</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="shipping_receiver_name" class="block text-gray-700 font-medium mb-2">Nama Penerima</label>
                <input type="text" id="shipping_receiver_name" v-model="form.shipping_receiver_name" class="w-full px-4 py-2 border rounded-md" required @input="updateStore">
            </div>
            <div>
                <label for="shipping_receiver_phone" class="block text-gray-700 font-medium mb-2">No. Telepon Penerima (Opsional)</label>
                <input type="tel" id="shipping_receiver_phone" v-model="form.shipping_receiver_phone" class="w-full px-4 py-2 border rounded-md" @input="updateStore">
            </div>
            <div class="md:col-span-2">
                <label for="shipping_address" class="block text-gray-700 font-medium mb-2">Alamat Lengkap</label>
                <textarea id="shipping_address" v-model="form.shipping_address" rows="3" class="w-full px-4 py-2 border rounded-md" required @input="updateStore"></textarea>
            </div>
            <div>
                <label for="shipping_province" class="block text-gray-700 font-medium mb-2">Provinsi</label>
                <input type="text" id="shipping_province" v-model="form.shipping_province" class="w-full px-4 py-2 border rounded-md" required @input="updateStore">
            </div>
            <div>
                <label for="shipping_city" class="block text-gray-700 font-medium mb-2">Kota/Kabupaten</label>
                <input type="text" id="shipping_city" v-model="form.shipping_city" class="w-full px-4 py-2 border rounded-md" required @input="updateStore">
            </div>
            <div>
                <label for="shipping_district" class="block text-gray-700 font-medium mb-2">Kecamatan</label>
                <input type="text" id="shipping_district" v-model="form.shipping_district" class="w-full px-4 py-2 border rounded-md" required @input="updateStore">
            </div>
            <div>
                <label for="shipping_postal_code" class="block text-gray-700 font-medium mb-2">Kode Pos</label>
                <input type="text" id="shipping_postal_code" v-model="form.shipping_postal_code" class="w-full px-4 py-2 border rounded-md" required @input="updateStore">
            </div>
            <div class="md:col-span-2">
                <label for="shipping_notes" class="block text-gray-700 font-medium mb-2">Catatan untuk Kurir (Opsional)</label>
                <textarea id="shipping_notes" v-model="form.shipping_notes" rows="2" class="w-full px-4 py-2 border rounded-md" @input="updateStore"></textarea>
            </div>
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
import shippingAddressImage from '../../assets/images/receiver-address.svg';

const props = defineProps({
    currentStep: Number,
    totalSteps: Number,
});

const checkoutStore = useCheckoutStore();
const emit = defineEmits(['next', 'prev']);

const form = reactive({
  shipping_receiver_name: checkoutStore.form.shipping_receiver_name,
  shipping_receiver_phone: checkoutStore.form.shipping_receiver_phone,
  shipping_address: checkoutStore.form.shipping_address,
  shipping_province: checkoutStore.form.shipping_province,
  shipping_city: checkoutStore.form.shipping_city,
  shipping_district: checkoutStore.form.shipping_district,
  shipping_postal_code: checkoutStore.form.shipping_postal_code,
  shipping_notes: checkoutStore.form.shipping_notes,
});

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