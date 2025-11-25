<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-start justify-center pt-20" @click.self="$emit('close')">
        <div class="fixed inset-0 bg-black opacity-50"></div>
        <div class="relative bg-white rounded-lg shadow-lg w-full max-w-2xl p-8">
            <button @click="$emit('close')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <div class="relative">
                <input
                    type="text"
                    placeholder="Search for products..."
                    class="w-full text-2xl border-0 focus:ring-0 focus:border-indigo-500 py-4"
                    v-model="searchQuery"
                    @keyup.enter="performSearch"
                    ref="searchInput"
                />
                <button @click="performSearch" class="absolute right-0 top-0 mt-4 mr-2 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, watch, nextTick } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    show: Boolean,
});

const emit = defineEmits(['close']);

const searchQuery = ref('');
const searchInput = ref(null);

const performSearch = () => {
    if (searchQuery.value.trim()) {
        router.get(route('products.index', { search: searchQuery.value }));
        emit('close');
    }
};

watch(() => props.show, (newValue) => {
    if (newValue) {
        nextTick(() => {
            searchInput.value?.focus();
        });
    }
});
</script>