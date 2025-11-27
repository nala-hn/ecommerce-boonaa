<template>
    <MainLayout>
        <Head title="Akun Saya" />
        <div class="container mx-auto px-4 py-8">
            <h1 class="text-3xl font-bold mb-8">Akun Saya</h1>

            <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8">
                <div v-if="!$page.props.auth.user">
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold mb-2">Nikmati Diskon Spesial dan Pantas Pesanan Kamu</h2>
                        <p class="text-gray-600 mb-4">Dapatkan kupon eksklusif, pantau riwayat pesanan dan penjualan kamu dengan mudah. Tetap terhubung dengan kami dan selalu tahu perkembangan pembelian kamu, semua dari satu platform.</p>
                        <div class="flex space-x-4">
                            <button @click="showLoginModal = true" class="bg-[#E0E0E0] text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-opacity-50">Login</button>
                            <button @click="showRegisterModal = true" class="bg-pink-800 text-white px-4 py-2 rounded-md hover:bg-pink-900 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-opacity-50">Daftar</button>
                        </div>
                    </div>
                </div>
                <div v-else>
                    <div class="flex border-b border-gray-200 mb-4">
                        <button
                            @click="activeTab = 'orders'"
                            :class="['py-2 px-4 text-sm font-medium', activeTab === 'orders' ? 'border-b-2 border-gray-800 text-gray-800' : 'text-gray-500 hover:text-gray-700']"
                        >
                            Pesanan
                        </button>
                        <button
                            @click="activeTab = 'wishlist'"
                            :class="['py-2 px-4 text-sm font-medium', activeTab === 'wishlist' ? 'border-b-2 border-gray-800 text-gray-800' : 'text-gray-500 hover:text-gray-700']"
                        >
                            Wishlist
                        </button>
                    </div>

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Order Saya (0)</h3>
                        <select v-model="selectedStatus" class="border-gray-300 focus:border-pink-800 focus:ring-pink-800 rounded-md shadow-sm text-sm">
                            <option>Semua status</option>
                            <option value="pending">Pending</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>

                    <div v-if="activeTab === 'orders'">
                        <OrderList :orders="orders" @view-order="openOrderDetailModal" />
                    </div>
                    <div v-else-if="activeTab === 'wishlist'">
                        <WishlistTab />
                    </div>
                    <div class="mt-12">
                        <RecommendedForYou />
                    </div>
                </div>
            </div>
        </div>

        <LoginModal :show="showLoginModal" @close="showLoginModal = false" @show-register="showRegisterModal = true; showLoginModal = false" />
        <RegisterModal :show="showRegisterModal" @close="showRegisterModal = false" @show-login="showLoginModal = true; showRegisterModal = false" />
        <PreferenceModal :show="showPreferenceModal" :categories="categories" @close="showPreferenceModal = false" />
        <OrderDetailModal :show="showOrderDetailModal" :order="selectedOrder" @close="showOrderDetailModal = false" />
    </MainLayout>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { Head, usePage, router } from '@inertiajs/vue3';
import MainLayout from '@/Components/Layout/MainLayout.vue';
import LoginModal from '@/Components/Partials/LoginModal.vue';
import RegisterModal from '@/Components/Partials/RegisterModal.vue';
import OrderList from '@/Components/Partials/OrderList.vue';
import WishlistTab from '@/Components/Partials/WishlistTab.vue';
import PreferenceModal from '@/Components/Partials/PreferenceModal.vue';
import RecommendedForYou from '@/Components/Partials/RecommendedForYou.vue';
import OrderDetailModal from '@/Components/Partials/OrderDetailModal.vue';

const props = defineProps({
    categories: Array,
    orders: Array,
    filters: Object,
});


const page = usePage();
const showPreferenceModal = ref(false);

onMounted(() => {
    console.log('Page props:', page.props);
    if (page.props.flash && page.props.flash.new_registration) {
        showPreferenceModal.value = true;
    }
});

const activeTab = ref('orders');
const showLoginModal = ref(false);
const showRegisterModal = ref(false);

const showOrderDetailModal = ref(false);
const selectedOrder = ref(null);

const openOrderDetailModal = (order) => {
    selectedOrder.value = order;
    showOrderDetailModal.value = true;
};

const selectedStatus = ref(props.filters.status || 'Semua status');

watch(selectedStatus, (newValue) => {
    router.get(route('account'), { status: newValue }, {
        preserveState: true,
        replace: true,
    });
});
</script>

<style scoped>
/* Add any specific styles for the account page here */
</style>