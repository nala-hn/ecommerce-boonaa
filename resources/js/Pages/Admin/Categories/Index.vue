<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Modal from '@/Components/Modal.vue';
import CategoryForm from '@/Components/Admin/CategoryForm.vue';

const props = defineProps({
    categories: Array,
});

const deleteCategory = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
        router.delete(route('admin.categories.destroy', id), {
            onSuccess: () => {
                router.reload({ only: ['categories'] });
            },
        });
    }
};

const showCategoryModal = ref(false);
const isEditMode = ref(false);
const categoryToEdit = ref(null);

const openCreateCategoryModal = () => {
    isEditMode.value = false;
    categoryToEdit.value = null;
    showCategoryModal.value = true;
};

const openEditCategoryModal = (category) => {
    isEditMode.value = true;
    categoryToEdit.value = category;
    showCategoryModal.value = true;
};

const closeModal = () => {
    showCategoryModal.value = false;
    isEditMode.value = false;
    categoryToEdit.value = null;
};

const handleFormSubmission = () => {
    closeModal();
    router.reload({ only: ['categories'] });
};
</script>

<template>
    <Head title="Admin Categories" />

    <AdminLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Kategori</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Daftar Kategori</h3>
                            <button @click="openCreateCategoryModal" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Tambah Kategori Baru
                            </button>
                        </div>

                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nama Kategori
                                    </th>
                                    <th scope="col" class="relative px-6 py-3">
                                        <span class="sr-only">Aksi</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="category in categories" :key="category.id">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ category.name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button @click="openEditCategoryModal(category)" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                        <button @click="deleteCategory(category.id)" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>

    <Modal :show="showCategoryModal" @close="closeModal">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">
                {{ isEditMode ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
            </h2>
            <CategoryForm
                :category="categoryToEdit"
                @submit="handleFormSubmission"
                @cancel="closeModal"
            />
        </div>
    </Modal>
</template>