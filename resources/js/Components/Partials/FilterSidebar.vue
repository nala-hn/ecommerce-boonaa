<template>
    <aside class="w-64 bg-gray-50 p-4">
        <h3 class="font-bold text-lg mb-4">Filters</h3>

        <!-- Price Range Filter -->
        <div class="mb-6">
            <h4 class="font-semibold mb-2">Price</h4>
            <div class="flex items-center justify-between text-sm">
                <span>{{ formatCurrency(filters.min_price) }}</span>
                <span>{{ formatCurrency(filters.max_price) }}</span>
            </div>
            <!-- A proper range slider could be implemented here -->
            <div class="mt-2">
                 <label for="min_price" class="text-sm">Min:</label>
                 <input type="number" v-model.number="filters.min_price" id="min_price" class="w-full border-gray-300 rounded-md text-sm">
                 <label for="max_price" class="mt-2 text-sm">Max:</label>
                 <input type="number" v-model.number="filters.max_price" id="max_price" class="w-full border-gray-300 rounded-md text-sm">
            </div>
        </div>

        <!-- Color Filter -->
        <div class="mb-6">
            <h4 class="font-semibold mb-2">Color</h4>
            <div class="space-y-2">
                <div v-for="color in availableColors" :key="color" class="flex items-center">
                    <input type="checkbox" :id="`color-${color}`" :value="color" v-model="filters.colors" class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                    <label :for="`color-${color}`" class="ml-3 text-sm text-gray-600">{{ capitalize(color) }}</label>
                </div>
            </div>
        </div>

        <!-- Category Filter -->
        <div class="mb-6">
            <h4 class="font-semibold mb-2">Category</h4>
            <div class="space-y-2">
                 <div v-for="category in categories" :key="category.id" class="flex items-center">
                    <input type="radio" :id="`category-${category.id}`" :value="category.id" v-model="filters.category" class="h-4 w-4 text-indigo-600 border-gray-300">
                    <label :for="`category-${category.id}`" class="ml-3 text-sm text-gray-600">{{ category.name }}</label>
                </div>
            </div>
        </div>
        
        <button @click="resetFilters" class="w-full py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gray-600 hover:bg-gray-700">
            Reset Filters
        </button>

    </aside>
</template>

<script setup>
import { ref, watch, defineProps, defineEmits } from 'vue';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    categories: Array,
    availableColors: Array,
    priceRange: Object,
    initialFilters: Object,
});

const emit = defineEmits(['update-filters']);

const filters = ref({
    min_price: props.initialFilters.min_price ?? props.priceRange.min,
    max_price: props.initialFilters.max_price ?? props.priceRange.max,
    colors: props.initialFilters.colors ?? [],
    category: props.initialFilters.category ?? null,
});

watch(filters, (newFilters) => {
    emit('update-filters', newFilters);
}, { deep: true });

const resetFilters = () => {
    filters.value = {
        min_price: props.priceRange.min,
        max_price: props.priceRange.max,
        colors: [],
        category: null,
    };
};

const formatCurrency = (value) => {
    if (value === null || value === undefined) return '';
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);
};

const capitalize = (s) => {
  if (typeof s !== 'string') return ''
  return s.charAt(0).toUpperCase() + s.slice(1)
}

</script>