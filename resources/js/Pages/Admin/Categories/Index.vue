<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Modal from '@/Components/Modal.vue';
import CategoryForm from '@/Components/Admin/CategoryForm.vue';
import ReusableTable from '@/Components/Admin/ReusableTable.vue';

const props = defineProps({
    categories: Object,
});

const columns = [
    { key: 'name', label: 'Nama Kategori' },
];

const deleteCategory = (category) => {
    if (confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
        router.delete(route('admin.categories.destroy', category.id), {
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

const refresh = () => {
    router.get(route('admin.categories.index'));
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
            <div class="sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Daftar Kategori</h3>
                            <div class="flex items-center space-x-2">
                                <button @click="refresh" class="inline-flex items-center p-2 bg-gray-200 border border-transparent rounded-md text-gray-600 hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.898 2.166l-1.581.89a5.002 5.002 0 00-8.736-1.583A5.002 5.002 0 0014 10a5.002 5.002 0 00-1.583 8.736l1.581.89A7.002 7.002 0 014.102 14.9V17a1 1 0 11-2 0v-4a1 1 0 011-1h4a1 1 0 110 2H5.101a5.002 5.002 0 008.736-1.583A5.002 5.002 0 006 10a5.002 5.002 0 001.583-8.736L6.002 5.101V3a1 1 0 01-2 0V2z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <button @click="openCreateCategoryModal" class="inline-flex items-center px-4 py-2 bg-[#F3C0D0] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#E9C4D0] focus:bg-[#E9C4D0] active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Tambah Kategori Baru
                                </button>
                            </div>
                        </div>

                        <ReusableTable :items="categories" :columns="columns" @edit="openEditCategoryModal"
                            @delete="deleteCategory" />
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