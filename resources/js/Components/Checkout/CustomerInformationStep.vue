<template>
    <div class="mb-8 p-6 bg-white rounded-lg shadow-md">
      <div class="flex items-center mb-4">
        <img :src="customerInfoImage" alt="Customer Information" class="w-16 h-16 mr-4">
        <h2 class="text-xl font-semibold">Informasi Pelanggan</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label for="name" class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
          <input
            type="text"
            id="name"
            v-model="form.guest_name"
            class="w-full px-4 py-2 border rounded-md"
            required
            @input="updateStore"
          >
        </div>
        <div>
          <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
          <input
            type="email"
            id="email"
            v-model="form.guest_email"
            class="w-full px-4 py-2 border rounded-md"
            required
            @input="updateStore"
          >
        </div>
        <div>
          <label for="phone_number" class="block text-gray-700 font-medium mb-2">Nomor Telepon</label>
          <input
            type="tel"
            id="phone_number"
            v-model="form.phone_number"
            class="w-full px-4 py-2 border rounded-md"
            required
            @input="updateStore"
          >
        </div>
      </div>
      <div class="flex justify-end mt-6">
        <button v-if="currentStep < totalSteps" @click="next" class="px-6 py-2 bg-pink-800 text-white rounded-md hover:bg-pink-900">Selanjutnya</button>
      </div>
    </div>
</template>

<script setup>
import { reactive, defineEmits, defineProps } from 'vue';
import { useCheckoutStore } from '@/Stores/checkout';
import customerInfoImage from '../../assets/images/cust-information.png';

const props = defineProps({
    currentStep: Number,
    totalSteps: Number,
});

const checkoutStore = useCheckoutStore();
const emit = defineEmits(['next']);

const form = reactive({
  guest_name: checkoutStore.form.guest_name,
  guest_email: checkoutStore.form.guest_email,
  phone_number: checkoutStore.form.phone_number,
});

const updateStore = () => {
  checkoutStore.updateFormData(form);
};

const next = () => {
    updateStore();
    emit('next');
}
</script>