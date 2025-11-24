<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Modal from '@/Components/Modal.vue';
import DiscountForm from '@/Components/Admin/DiscountForm.vue';

const props = defineProps({
    discounts: Array,
    products: Array,
});

const deleteDiscount = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus diskon ini?')) {
        router.delete(route('admin.discounts.destroy', id), {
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
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Daftar Diskon</h3>
                            <button @click="openCreateDiscountModal" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Tambah Diskon Baru
                            </button>
                        </div>

                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Kode
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tipe
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nilai
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Berlaku Dari
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Berlaku Hingga
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Produk Terkait
                                    </th>
                                    <th scope="col" class="relative px-6 py-3">
                                        <span class="sr-only">Aksi</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="discount in discounts" :key="discount.id">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ discount.code }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ discount.type }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ discount.discount_value }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ new Date(discount.valid_from).toLocaleDateString() }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ new Date(discount.valid_to).toLocaleDateString() }}</div>
                                    </td>
                                     <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            <span v-if="discount.products.length > 0">
                                                {{ discount.products.map(p => p.name).join(', ') }}
                                            </span>
                                            <span v-else>
                                                Semua Produk
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button @click="openEditDiscountModal(discount)" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                        <button @click="deleteDiscount(discount.id)" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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