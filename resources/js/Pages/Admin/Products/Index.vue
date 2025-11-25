<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { watch, ref } from 'vue';
import Modal from '@/Components/Modal.vue';
import ProductForm from '@/Components/Admin/ProductForm.vue';
import ConfirmationModal from '@/Components/ConfirmationModal.vue';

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
                            <button @click="openCreateProductModal"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Tambah Produk Baru
                            </button>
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

                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Gambar
                                    </th>
                                    <th scope="col"
                                        class="w-[150px] px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nama Produk
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Harga
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Stok
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Kategori
                                    </th>
                                    <th scope="col" class="relative px-6 py-3">
                                        <span class="sr-only">Aksi</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="product in products.data" :key="product.id">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <img v-if="product.images && product.images.length > 0"
                                            :src="product.images[0].path" alt="Product Image"
                                            class="h-10 w-10 object-cover rounded-full">
                                        <span v-else class="text-sm text-gray-500">No Image</span>
                                    </td>
                                    <td class="w-[150px] px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ product.name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ product.price }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ product.images_sum_stock }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ product.category ? product.category.name :
                                            'N/A'
                                            }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button @click="openEditProductModal(product)"
                                            class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                        <button @click="openDeleteConfirmationModal(product)"
                                            class="text-red-600 hover:text-red-900">Hapus</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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