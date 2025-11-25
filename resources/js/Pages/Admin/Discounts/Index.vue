<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Modal from '@/Components/Modal.vue';
import DiscountForm from '@/Components/Admin/DiscountForm.vue';
import ReusableTable from '@/Components/Admin/ReusableTable.vue';

const props = defineProps({
    discounts: Object,
    products: Array,
});

const columns = [
    { key: 'code', label: 'Kode' },
    { key: 'type', label: 'Tipe' },
    { key: 'discount_value', label: 'Nilai' },
    { key: 'valid_from', label: 'Berlaku Dari' },
    { key: 'valid_to', label: 'Berlaku Hingga' },
    { key: 'products', label: 'Produk Terkait' },
];

const deleteDiscount = (discount) => {
    if (confirm('Apakah Anda yakin ingin menghapus diskon ini?')) {
        router.delete(route('admin.discounts.destroy', discount.id), {
            onSuccess: () => {
                router.reload({ only: ['discounts'] });
            },
        });
    }
};

const showDiscountModal = ref(false);
const isEditMode = ref(false);
const discountToEdit = ref(null);

const openCreateDiscountModal = () => {
    isEditMode.value = false;
    discountToEdit.value = null;
    showDiscountModal.value = true;
};

const openEditDiscountModal = (discount) => {
    isEditMode.value = true;
    discountToEdit.value = discount;
    showDiscountModal.value = true;
};

const refresh = () => {
    router.get(route('admin.discounts.index'));
};

const closeModal = () => {
    showDiscountModal.value = false;
    isEditMode.value = false;
    discountToEdit.value = null;
};

const handleFormSubmission = () => {
    closeModal();
    router.reload({ only: ['discounts'] });
};
</script>

<template>
    <Head title="Admin Discounts" />

    <AdminLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Diskon</h2>
        </template>

        <div class="py-12">
            <div class="sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Daftar Diskon</h3>
                            <div class="flex items-center space-x-2">
                                <button @click="refresh" class="inline-flex items-center p-2 bg-gray-200 border border-transparent rounded-md text-gray-600 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.898 2.166l-1.581.89a5.002 5.002 0 00-8.736-1.583A5.002 5.002 0 0014 10a5.002 5.002 0 00-1.583 8.736l1.581.89A7.002 7.002 0 014.102 14.9V17a1 1 0 11-2 0v-4a1 1 0 011-1h4a1 1 0 110 2H5.101a5.002 5.002 0 008.736-1.583A5.002 5.002 0 006 10a5.002 5.002 0 001.583-8.736L6.002 5.101V3a1 1 0 01-2 0V2z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <button @click="openCreateDiscountModal" class="inline-flex items-center px-4 py-2 bg-[#F3C0D0] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#E9C4D0] focus:bg-[#E9C4D0] active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Tambah Diskon Baru
                                </button>
                            </div>
                        </div>

                        <ReusableTable :items="discounts" :columns="columns" @edit="openEditDiscountModal"
                            @delete="deleteDiscount">
                            <template #cell(valid_from)="{ item }">
                                {{ new Date(item.valid_from).toLocaleDateString() }}
                            </template>
                            <template #cell(valid_to)="{ item }">
                                {{ new Date(item.valid_to).toLocaleDateString() }}
                            </template>
                            <template #cell(products)="{ item }">
                                <span v-if="item.products.length > 0">
                                    {{ item.products.map(p => p.name).join(', ') }}
                                </span>
                                <span v-else>
                                    Semua Produk
                                </span>
                            </template>
                        </ReusableTable>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>

    <Modal :show="showDiscountModal" @close="closeModal">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">
                {{ isEditMode ? 'Edit Diskon' : 'Tambah Diskon Baru' }}
            </h2>
            <DiscountForm
                :discount="discountToEdit"
                :products="products"
                @submit="handleFormSubmission"
                @cancel="closeModal"
            />
        </div>
    </Modal>
</template>