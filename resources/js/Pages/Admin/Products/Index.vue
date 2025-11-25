<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { watch, ref } from 'vue';
import Modal from '@/Components/Modal.vue';
import ProductForm from '@/Components/Admin/ProductForm.vue';
import ConfirmationModal from '@/Components/ConfirmationModal.vue';
import ReusableTable from '@/Components/Admin/ReusableTable.vue';

const props = defineProps({
    products: Object,
    filters: Object,
    categories: Array,
});

const search = ref(props.filters.search);
const categoryFilter = ref(props.filters.category_id);

const showProductModal = ref(false);
const isEditMode = ref(false);
const productToEdit = ref(null);

const showDeleteModal = ref(false);
const productToDelete = ref(null);

const columns = [
    { key: 'images', label: 'Gambar' },
    { key: 'name', label: 'Nama Produk' },
    { key: 'price', label: 'Harga' },
    { key: 'images_sum_stock', label: 'Stok' },
    { key: 'category', label: 'Kategori' },
];

const openCreateProductModal = () => {
    isEditMode.value = false;
    productToEdit.value = null;
    showProductModal.value = true;
};

const openEditProductModal = (product) => {
    isEditMode.value = true;
    productToEdit.value = product;
    showProductModal.value = true;
};

const closeModal = () => {
    showProductModal.value = false;
    isEditMode.value = false;
    productToEdit.value = null;
};

const openDeleteConfirmationModal = (product) => {
    productToDelete.value = product;
    showDeleteModal.value = true;
};

const closeDeleteModal = () => {
    showDeleteModal.value = false;
    productToDelete.value = null;
};

const confirmProductDeletion = () => {
    if (productToDelete.value) {
        router.delete(route('admin.products.destroy', productToDelete.value.id), {
            onSuccess: () => closeDeleteModal(),
        });
    }
};

const handleFormSubmission = () => {
    closeModal();
    router.reload({ only: ['products'] });
};

watch([search, categoryFilter], ([newSearch, newCategoryFilter]) => {
    router.get(route('admin.products.index'), {
        search: newSearch,
        category_id: newCategoryFilter,
    }, {
        preserveState: true,
        replace: true,
    });
});

const refresh = () => {
    router.get(route('admin.products.index'));
};

</script>

<template>

    <Head title="Admin Products" />

    <AdminLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Produk</h2>
        </template>

        <div class="py-12">
            <div class="sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Daftar Produk</h3>
                            <div class="flex items-center space-x-2">
                                <button @click="refresh" class="inline-flex items-center p-2 bg-gray-200 border border-transparent rounded-md text-gray-600 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.898 2.166l-1.581.89a5.002 5.002 0 00-8.736-1.583A5.002 5.002 0 0014 10a5.002 5.002 0 00-1.583 8.736l1.581.89A7.002 7.002 0 014.102 14.9V17a1 1 0 11-2 0v-4a1 1 0 011-1h4a1 1 0 110 2H5.101a5.002 5.002 0 008.736-1.583A5.002 5.002 0 006 10a5.002 5.002 0 001.583-8.736L6.002 5.101V3a1 1 0 01-2 0V2z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <button @click="openCreateProductModal"
                                    class="inline-flex items-center px-4 py-2 bg-[#F3C0D0] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#E9C4D0] focus:bg-[#E9C4D0] active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Tambah Produk Baru
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center mb-4 space-x-4">
                            <input type="text" v-model="search" placeholder="Cari produk..."
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" />
                            <select v-model="categoryFilter"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option :value="null">Semua Kategori</option>
                                <option v-for="category in categories" :key="category.id" :value="category.id">
                                    {{ category.name }}
                                </option>
                            </select>
                        </div>

                        <ReusableTable :items="products" :columns="columns" @edit="openEditProductModal"
                            @delete="openDeleteConfirmationModal">
                            <template #cell(images)="{ item }">
                                <img v-if="item.images && item.images.length > 0" :src="item.images[0].path"
                                    alt="Product Image" class="h-10 w-10 object-cover rounded-full">
                                <span v-else class="text-sm text-gray-500">No Image</span>
                            </template>
                            <template #cell(category)="{ item }">
                                {{ item.category ? item.category.name : 'N/A' }}
                            </template>
                        </ReusableTable>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>

    <Modal :show="showProductModal" @close="closeModal">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">
                {{ isEditMode ? 'Edit Produk' : 'Tambah Produk Baru' }}
            </h2>
            <ProductForm :product="productToEdit" :categories="categories" @submit="handleFormSubmission"
                @cancel="closeModal" />
        </div>
    </Modal>

    <ConfirmationModal :show="showDeleteModal" title="Hapus Produk"
        :message="'Apakah Anda yakin ingin menghapus produk \'' + (productToDelete ? productToDelete.name : '') + '\'? Tindakan ini tidak dapat dibatalkan.'"
        @close="closeDeleteModal" @confirm="confirmProductDeletion" />
</template>