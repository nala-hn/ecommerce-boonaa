<script setup>
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import image from '@/assets/images/Thinking face-bro.png';

defineProps({
    show: { type: Boolean, default: false },
    title: { type: String, default: 'Konfirmasi Tindakan' },
    message: { type: String, default: 'Apakah Anda yakin ingin melanjutkan?' }
});

const emit = defineEmits(['confirm', 'close']);
</script>

<template>
    <Modal :show="show" @close="emit('close')">
        <div class="p-6 text-center">
            <h2 class="text-lg font-medium text-gray-900">{{ title }}</h2>
            <img :src="image" alt="image" class="w-60 h-60 mx-auto">
            <p class="mt-2 text-sm text-gray-600">{{ message }}</p>
            <div class="mt-24 flex justify-center">
                <SecondaryButton @click="emit('close')">Batal</SecondaryButton>
                <DangerButton class="ml-3" @click="emit('confirm')">Konfirmasi</DangerButton>
            </div>
        </div>
    </Modal>
</template>