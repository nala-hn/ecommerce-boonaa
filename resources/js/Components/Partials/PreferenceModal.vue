<template>
    <Modal :show="show" @close="$emit('close')">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Pilih Preferensi Anda</h2>
            <p class="text-sm text-gray-600 mb-4">Bantu kami merekomendasikan produk yang Anda sukai.</p>
            <form @submit.prevent="submit">
                <div class="grid grid-cols-2 gap-4">
                    <div v-for="category in categories" :key="category.id">
                        <label class="flex items-center space-x-3">
                            <input type="checkbox" :value="category.id" v-model="selectedCategories" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" />
                            <span class="text-gray-700">{{ category.name }}</span>
                        </label>
                    </div>
                </div>
                <div class="flex justify-end mt-6">
                    <button type="submit" :class="{ 'opacity-25': form.processing }" :disabled="form.processing" class="bg-[#F3C0D0] text-white px-4 py-2 rounded-md hover:bg-[#E9C4D0] focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-opacity-50">
                        Simpan Preferensi
                    </button>
                </div>
            </form>
        </div>
    </Modal>
</template>

<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';

const props = defineProps({
    show: Boolean,
    categories: Array,
});

const emit = defineEmits(['close']);

const selectedCategories = ref([]);

const form = useForm({
    categories: selectedCategories,
});

const submit = () => {
    form.post(route('user.preferences.store'), {
        onSuccess: () => emit('close'),
    });
};
</script>