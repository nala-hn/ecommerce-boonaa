<template>
    <MainLayout>
        <Hero :title="heroTitle" />

        <div class="container mx-auto px-4 py-8">
            <div class="flex flex-col md:flex-row gap-8">
                
                <FilterSidebar
                    :categories="categories"
                    :available-colors="availableColors"
                    :price-range="priceRange"
                    :initial-filters="filters"
                    @update-filters="handleFilterUpdate"
                />

                <main class="flex-1">
                    <div v-if="products.data.length > 0">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            <ProductCard
                                v-for="product in products.data"
                                :key="product.id"
                                :product="product"
                            />
                        </div>

                        <!-- Pagination -->
                        <div class="mt-8 flex justify-center space-x-1">
                            <template v-for="(link, index) in products.links" :key="index">
                                <Link
                                    v-if="link.url"
                                    :href="link.url"
                                    v-html="link.label"
                                    class="px-4 py-2 border rounded-md"
                                    :class="{ 'bg-indigo-500 text-white': link.active, 'hover:bg-gray-100': !link.active, 'text-gray-400': !link.url }"
                                    preserve-scroll
                                />
                                <span
                                    v-else
                                    v-html="link.label"
                                    class="px-4 py-2 border rounded-md text-gray-400 cursor-default"
                                />
                            </template>
                        </div>
                    </div>
                    <div v-else class="text-center text-gray-500 text-xl py-16">
                        <p>No products found matching your criteria.</p>
                        <p class="text-sm mt-2">Try adjusting your filters.</p>
                    </div>
                </main>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { computed } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import MainLayout from '@/Components/Layout/MainLayout.vue';
import ProductCard from '@/Components/UI/ProductCard.vue';
import FilterSidebar from '@/Components/Partials/FilterSidebar.vue';
import Hero from '@/Components/UI/Hero.vue';
import { throttle } from 'lodash';


const props = defineProps({
    products: Object,
    categories: Array,
    filters: Object,
    availableColors: Array,
    priceRange: Object,
});

const page = usePage();

const heroTitle = computed(() => {
    if (props.filters.category) {
        const category = props.categories.find(c => c.id == props.filters.category);
        return category ? category.name : 'Products';
    }
    if (props.filters.on_sale) {
        return 'Exclusive Sale';
    }
    if (props.filters.sort === 'newest') {
        return 'New Arrivals';
    }
    if (props.filters.sort === 'bestsellers') {
        return 'Best Sellers';
    }
    return 'Shop All Products';
});


const handleFilterUpdate = throttle((newFilters) => {
    // Clean up the filters object to remove null, undefined, or empty values
    const cleanFilters = Object.entries(newFilters).reduce((acc, [key, value]) => {
        if (value !== null && value !== undefined && value !== '') {
            if (Array.isArray(value) && value.length === 0) {
                return acc;
            }
            acc[key] = value;
        }
        return acc;
    }, {});

    router.get(route('products.index'), cleanFilters, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}, 500); // Throttle to 500ms

</script>

<style scoped>
/* Add any specific styles for the product index page here */
</style>