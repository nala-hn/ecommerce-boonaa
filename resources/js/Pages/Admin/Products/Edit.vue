<template>
    <AdminLayout title="Edit Produk">
        <template #header>
            Edit Produk
        </template>

        <div class="py-12">
            <div class="sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <ProductForm
                        :product="product"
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

const props = defineProps({
    product: Object,
    categories: Array,
});

const submit = (form) => {
    router.post(route('admin.products.update', props.product.id), {
        _method: 'put',
        ...form,
    });
};

const cancel = () => {
    router.get(route('admin.products.index'));
};
</script>