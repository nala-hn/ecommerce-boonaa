<script setup>
import Modal from '@/Components/Modal.vue';
import { defineProps, defineEmits } from 'vue';

const props = defineProps({
  show: Boolean,
});

const emit = defineEmits(['close']);

const close = () => {
  emit('close');
};
</script>

<template>
    <Modal :show="show" @close="close">
        <div class="p-6 text-center">
            <svg class="mx-auto mb-4 h-16 w-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h2 class="text-2xl font-bold mb-2">Pesanan Berhasil!</h2>
            <p class="text-gray-600 mb-6">Terima kasih telah berbelanja. Kami akan segera memproses pesanan Anda.</p>
            <button @click="close" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition duration-300">
                Tutup
            </button>
        </div>
    </Modal>
</template>