<template>
    <div class="min-h-screen flex flex-col">
        <Navbar @open-cart="cartStore.openSidebar()" />

        <main class="flex-grow">
            <slot />
        </main>

        <Footer />

        <!-- Quick Add To Cart Modal -->
        <QuickAddToCartModal
            :show="showQuickAddToCartModal"
            :product="selectedProductForModal"
            @close="showQuickAddToCartModal = false"
            @add-to-cart="handleAddToCart"
        />

        <!-- Cart Sidebar -->
        <CartSidebar
            :show="cartStore.isSidebarOpen"
            @close="cartStore.closeSidebar()"
            @checkout="handleCheckout"
        />
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/cart';
import Navbar from '@/Components/Layout/Navbar.vue';
import Footer from '@/Components/Layout/Footer.vue';
import QuickAddToCartModal from '@/Components/Partials/QuickAddToCartModal.vue';
import CartSidebar from '@/Components/Partials/CartSidebar.vue';

const cartStore = useCartStore();
const page = usePage();

const showQuickAddToCartModal = ref(false);
const selectedProductForModal = ref(null);

// Expose functions to be called from child components or pages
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
    showQuickAddToCartModal.value = false; // Close modal after adding
};

const handleCheckout = () => {
    cartStore.closeSidebar();
    // Navigate to checkout page
    // This assumes you have a 'checkout' route defined in Laravel
    // For now, we'll just log it.
    console.log('Navigating to checkout page...');
    // Example: router.visit(route('checkout'));
    // You might need to import router from inertia-vue3 if you want to use it here
    // For now, we'll use a simple alert or console log
    alert('Proceeding to checkout!');
};

// Provide these functions globally so child components can use them
// This is a common pattern for modals/sidebars that need to be triggered from deep within the component tree
import { provide } from 'vue';
provide('openQuickAddToCartModal', openQuickAddToCartModal);

</script>

<style scoped>
/* Tambahkan styling khusus untuk MainLayout.vue di sini jika diperlukan */
</style>