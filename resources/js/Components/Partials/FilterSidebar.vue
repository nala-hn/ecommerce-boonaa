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
            <div class="mt-4">
                <Slider
                    v-model="priceValue"
                    :min="parseInt(priceRange.min)"
                    :max="parseInt(priceRange.max)"
                    :step="10000"
                    :tooltips="false"
                    @update="updatePriceFilter"
                    class="slider-blue"
                />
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
import { ref, watch, defineProps, defineEmits, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Slider from '@vueform/slider';
import debounce from 'lodash.debounce';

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

const priceValue = computed({
    get: () => [filters.value.min_price, filters.value.max_price],
    set: (newValue) => {
        filters.value.min_price = newValue[0];
        filters.value.max_price = newValue[1];
    }
});

const debouncedEmit = debounce((newFilters) => {
    emit('update-filters', newFilters);
}, 300);

watch(filters, (newFilters) => {
    debouncedEmit(newFilters);
}, { deep: true });

const updatePriceFilter = (values) => {
    filters.value.min_price = values[0];
    filters.value.max_price = values[1];
};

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