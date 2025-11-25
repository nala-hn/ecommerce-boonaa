<template>
    <nav class="bg-white shadow p-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-lg font-bold">Oclo</div>
            <div class="flex items-center space-x-4">
                <Link :href="route('products.index')" class="text-gray-600 hover:text-gray-900">Shop All</Link>
                <a href="#new-arrivals" @click.prevent="scrollTo('new-arrivals')" class="text-gray-600 hover:text-gray-900">New Arrivals</a>
                <CategoryDropdown :categories="categories" />
                <a href="#best-sellers" @click.prevent="scrollTo('best-sellers')" class="text-gray-600 hover:text-gray-900">Best Sellers</a>
                <Link :href="route('products.index', { on_sale: true })" class="text-gray-600 hover:text-gray-900">Exclusive Sale</Link>
            </div>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <input
                        type="text"
                        placeholder="Search products..."
                        class="border-gray-300 rounded-md px-3 py-1 text-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                        v-model="searchQuery"
                        @keyup.enter="performSearch"
                    />
                    <button @click="performSearch" class="absolute right-0 top-0 mt-2 mr-2 text-gray-600 hover:text-gray-900">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>

                <div class="relative" v-if="page.props.auth.user">
                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button class="flex items-center text-sm font-medium text-gray-600 hover:text-gray-900 focus:outline-none transition duration-150 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </button>
                        </template>

                        <template #content>
                            <DropdownLink :href="route('account')"> Akun Saya </DropdownLink>
                            <DropdownLink :href="route('logout')" method="post" as="button">
                                Log Out
                            </DropdownLink>
                        </template>
                    </Dropdown>
                </div>

                <button @click="openCartSidebar" class="relative text-gray-600 hover:text-gray-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 010 4z" />
                    </svg>
                    <span v-if="cartStore.cartCount > 0" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                        {{ cartStore.cartCount }}
                    </span>
                </button>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { Link, usePage, router } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/cart';
import CategoryDropdown from '@/Components/UI/CategoryDropdown.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { computed, ref } from 'vue';

const page = usePage();
const categories = computed(() => page.props.categories);

const cartStore = useCartStore();

const emit = defineEmits(['open-cart']);

const searchQuery = ref('');

const performSearch = () => {
    router.get(route('products.index', { search: searchQuery.value }));
};

const openCartSidebar = () => {
    emit('open-cart');
};

const scrollTo = (id) => {
    const element = document.getElementById(id);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth' });
    }
};
</script>

<style scoped>
/* Tambahkan styling khusus untuk Navbar.vue di sini jika diperlukan */
</style>