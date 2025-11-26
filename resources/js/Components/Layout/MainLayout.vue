<template>
    <div class="min-h-screen flex flex-col">
        <Navbar @open-cart="cartStore.openSidebar()" :is-landing-page="isLandingPage" />

        <main class="flex-grow, pt-20" :key="page.url" :is-landing-page="isLandingPage">
            <slot />
        </main>

        <Footer />

        <QuickAddToCartModal
            :show="showQuickAddToCartModal"
            :product="selectedProductForModal"
            @close="showQuickAddToCartModal = false"
            @add-to-cart="handleAddToCart"
        />

        <div
            v-if="cartStore.isSidebarOpen"
            class="fixed inset-0 bg-black bg-opacity-50 z-40"
            @click="cartStore.closeSidebar()"
        ></div>

        <CartSidebar
            :show="cartStore.isSidebarOpen"
            @close="cartStore.closeSidebar()"
            @checkout="handleCheckout"
        />

        <Notification />
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/cart';
import Navbar from '@/Components/Layout/Navbar.vue';
import Footer from '@/Components/Layout/Footer.vue';
import QuickAddToCartModal from '@/Components/Partials/QuickAddToCartModal.vue';
import CartSidebar from '@/Components/Partials/CartSidebar.vue';
import Notification from '@/Components/Notification.vue';

const cartStore = useCartStore();
const page = usePage();

const isLandingPage = computed(() => page.component === 'Landing');

const showQuickAddToCartModal = ref(false);
const selectedProductForModal = ref(null);

const openQuickAddToCartModal = (product) => {
    selectedProductForModal.value = product;
    showQuickAddToCartModal.value = true;
};

const handleAddToCart = (item) => {
    cartStore.addItem(
        item.product,
        item.quantity,
        item.priceAtTimeOfAdding,
        item.selectedVariant
    );
    showQuickAddToCartModal.value = false;
};

const handleCheckout = () => {
    cartStore.closeSidebar();
    router.visit(route('checkout'));
};

import { provide } from 'vue';
provide('openQuickAddToCartModal', openQuickAddToCartModal);

</script>

<style scoped>
</style>