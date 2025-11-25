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
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Daftar Pesanan</h3>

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