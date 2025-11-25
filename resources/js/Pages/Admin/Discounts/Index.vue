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
                            <button @click="openCreateDiscountModal" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Tambah Diskon Baru
                            </button>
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