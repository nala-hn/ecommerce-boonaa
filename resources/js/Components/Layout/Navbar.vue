<template>
    <nav :class="navClasses">
        <div class="container mx-auto flex h-full justify-between my-auto items-center">
            <div class="text-lg font-bold" :class="textClasses">
                <Link :href="route('landing')" :class="textClasses">Boonaa</Link>
            </div>
            <div class="flex items-center space-x-4">
                <Link :href="route('products.index')" :class="textClasses">Shop All</Link>
                <Link :href="route('products.index', { sort: 'newest' })" :class="textClasses">New Arrivals</Link>
                <CategoryDropdown :categories="categories" :text-class="textClasses" />
                <Link :href="route('products.index', { sort: 'bestsellers' })" :class="textClasses">Best Sellers</Link>
                <Link :href="route('products.index', { on_sale: true })" :class="textClasses">Exclusive Sale</Link>
            </div>
            <div class="flex items-center space-x-4">
                <button @click="showSearchModal = true" :class="textClasses">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>

                <div class="relative" v-if="page.props.auth.user">
                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button class="flex items-center text-sm font-medium focus:outline-none transition duration-150 ease-in-out" :class="textClasses">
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
                <div v-else>
                    <Link :href="route('account')" :class="textClasses">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </Link>
                </div>

                <button @click="openCartSidebar" class="relative" :class="textClasses">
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
    <SearchModal :show="showSearchModal" @close="showSearchModal = false" />
</template>

<script setup>
import { Link, usePage, router } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/cart';
import CategoryDropdown from '@/Components/UI/CategoryDropdown.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import SearchModal from '@/Components/UI/SearchModal.vue';
import { computed, ref, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    isLandingPage: Boolean,
});

const page = usePage();
const categories = computed(() => page.props.categories);

const cartStore = useCartStore();

const emit = defineEmits(['open-cart']);

const scrolled = ref(false);

const handleScroll = () => {
    scrolled.value = window.scrollY > 50;
};

onMounted(() => {
    if (props.isLandingPage) {
        window.addEventListener('scroll', handleScroll);
    }
});

onUnmounted(() => {
    if (props.isLandingPage) {
        window.removeEventListener('scroll', handleScroll);
    }
});

const navClasses = computed(() => {
    const baseClasses = 'h-20 p-4 fixed top-0 left-0 right-0 z-50 transition-all duration-300';
    if (props.isLandingPage && !scrolled.value) {
        return `${baseClasses} bg-transparent shadow-none`;
    }
    return `${baseClasses} bg-white shadow`;
});

const textClasses = computed(() => {
    if (props.isLandingPage && !scrolled.value) {
        return 'text-white hover:text-gray-200';
    }
    return 'text-gray-600 hover:text-gray-900';
});

const showSearchModal = ref(false);

const openCartSidebar = () => {
    emit('open-cart');
};

</script>

<style scoped>
/* Tambahkan styling khusus untuk Navbar.vue di sini jika diperlukan */
</style>