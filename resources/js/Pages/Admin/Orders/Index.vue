<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Modal from '@/Components/Modal.vue';
import OrderDetailModal from '@/Components/Admin/OrderDetailModal.vue';
import ReusableTable from '@/Components/Admin/ReusableTable.vue';

const props = defineProps({
    orders: Object,
});

const columns = [
    { key: 'id', label: 'ID Pesanan' },
    { key: 'user.name', label: 'Pelanggan' },
    { key: 'total_amount', label: 'Total' },
    { key: 'status', label: 'Status' },
    { key: 'created_at', label: 'Tanggal Pesanan' },
];

const showOrderDetailModal = ref(false);
const orderToView = ref(null);

const openOrderDetailModal = (order) => {
    orderToView.value = order;
    showOrderDetailModal.value = true;
};

const closeModal = () => {
    showOrderDetailModal.value = false;
    orderToView.value = null;
};

const refresh = () => {
    router.get(route('admin.orders.index'));
};

const handleStatusUpdated = () => {
    router.reload({ only: ['orders'] });
};
</script>

<template>
    <Head title="Admin Orders" />

    <AdminLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Pesanan</h2>
        </template>

        <div class="py-12">
            <div class="sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Daftar Pesanan</h3>
                            <button @click="refresh" class="inline-flex items-center p-2 bg-gray-200 border border-transparent rounded-md text-gray-600 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.898 2.166l-1.581.89a5.002 5.002 0 00-8.736-1.583A5.002 5.002 0 0014 10a5.002 5.002 0 00-1.583 8.736l1.581.89A7.002 7.002 0 014.102 14.9V17a1 1 0 11-2 0v-4a1 1 0 011-1h4a1 1 0 110 2H5.101a5.002 5.002 0 008.736-1.583A5.002 5.002 0 006 10a5.002 5.002 0 001.583-8.736L6.002 5.101V3a1 1 0 01-2 0V2z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>

                        <ReusableTable :items="orders" :columns="columns" :actions="['view']">
                            <template #cell(created_at)="{ item }">
                                {{ new Date(item.created_at).toLocaleDateString() }}
                            </template>
                            <template #actions="{ item }">
                                <button @click="openOrderDetailModal(item)"
                                    class="text-indigo-600 hover:text-indigo-900">
                                    Lihat Detail
                                </button>
                            </template>
                        </ReusableTable>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>

    <Modal :show="showOrderDetailModal" @close="closeModal">
        <OrderDetailModal
            :order="orderToView"
            @close="closeModal"
            @statusUpdated="handleStatusUpdated"
        />
    </Modal>
</template>