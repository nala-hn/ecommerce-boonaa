<template>
    <div class="relative" @mouseenter="showDropdown = true" @mouseleave="showDropdown = false">
        <button class="text-gray-600 hover:text-gray-900">
            Categories
        </button>
        <div v-if="showDropdown" class="absolute z-10 mt-2 w-48 bg-white rounded-md shadow-lg">
            <Link
                v-for="category in categories"
                :key="category.id"
                :href="route('products.index', { category: category.id })"
                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
            >
                {{ category.name }}
            </Link>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
});

const showDropdown = ref(false);
</script>