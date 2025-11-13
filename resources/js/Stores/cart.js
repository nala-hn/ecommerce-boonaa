import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useCartStore = defineStore('cart', () => {
    const items = ref([]);
    const isSidebarOpen = ref(false);

    const cartCount = computed(() => items.value.reduce((acc, item) => acc + item.quantity, 0));
    const cartTotal = computed(() => items.value.reduce((acc, item) => acc + (parseFloat(item.product.price.replace('Rp ', '').replace('.', '')) * item.quantity), 0));

    function addItem(product, quantity) {
        const existingItem = items.value.find(item => item.product.id === product.id);
        if (existingItem) {
            existingItem.quantity += quantity;
        } else {
            items.value.push({ product, quantity });
        }
        isSidebarOpen.value = true; // Open sidebar when item is added
    }

    function removeItem(productId) {
        items.value = items.value.filter(item => item.product.id !== productId);
    }

    function updateQuantity(productId, newQuantity) {
        const item = items.value.find(item => item.product.id === productId);
        if (item) {
            item.quantity = newQuantity;
        }
    }

    function openSidebar() {
        isSidebarOpen.value = true;
    }

    function closeSidebar() {
        isSidebarOpen.value = false;
    }

    return {
        items,
        isSidebarOpen,
        cartCount,
        cartTotal,
        addItem,
        removeItem,
        updateQuantity,
        openSidebar,
        closeSidebar
    };
});