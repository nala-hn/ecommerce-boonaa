<template>
    <AdminLayout title="Tambah Produk Baru">
        <template #header>
            Tambah Produk Baru
        </template>

        <div class="py-12">
            <div class="sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <ProductForm
                        :categories="categories"
                        @submit="submit"
                        @cancel="cancel"
                    />
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ProductForm from '@/Components/Admin/ProductForm.vue';
import { router } from '@inertiajs/vue3';

defineProps({
    categories: Array,
});

const submit = (form) => {
    form.post(route('admin.products.store'));
};

const cancel = () => {
    router.get(route('admin.products.index'));
};
</script>