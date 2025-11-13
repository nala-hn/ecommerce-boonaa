<template>
    <AdminLayout title="Tambah Produk Baru">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Produk Baru</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <form @submit.prevent="submit" enctype="multipart/form-data">
                        <div class="mb-4">
                            <InputLabel for="category_id" value="Kategori" />
                            <select
                                id="category_id"
                                v-model="form.category_id"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                required
                            >
                                <option value="" disabled>Pilih Kategori</option>
                                <option v-for="category in categories" :key="category.id" :value="category.id">
                                    {{ category.name }}
                                </option>
                            </select>
                            <InputError class="mt-2" :message="form.errors.category_id" />
                        </div>

                        <div class="mb-4">
                            <InputLabel for="name" value="Nama Produk" />
                            <TextInput
                                id="name"
                                type="text"
                                class="mt-1 block w-full"
                                v-model="form.name"
                                required
                                autofocus
                            />
                            <InputError class="mt-2" :message="form.errors.name" />
                        </div>

                        <div class="mb-4">
                            <InputLabel for="description" value="Deskripsi" />
                            <textarea
                                id="description"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                v-model="form.description"
                                required
                            ></textarea>
                            <InputError class="mt-2" :message="form.errors.description" />
                        </div>

                        <div class="mb-4">
                            <InputLabel for="price" value="Harga" />
                            <TextInput
                                id="price"
                                type="number"
                                class="mt-1 block w-full"
                                v-model="form.price"
                                required
                                min="0"
                            />
                            <InputError class="mt-2" :message="form.errors.price" />
                        </div>

                        <div class="mb-4">
                            <InputLabel for="stock" value="Stok" />
                            <TextInput
                                id="stock"
                                type="number"
                                class="mt-1 block w-full"
                                v-model="form.stock"
                                required
                                min="0"
                            />
                            <InputError class="mt-2" :message="form.errors.stock" />
                        </div>

                        <div class="mb-4">
                            <InputLabel for="images" value="Gambar Produk" />
                            <input
                                type="file"
                                id="images"
                                multiple
                                @change="handleImageUpload"
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                            />
                            <InputError class="mt-2" :message="form.errors['images.0.file']" />
                            <div v-for="(image, index) in form.images" :key="index" class="flex items-center mt-4 space-x-4">
                                <img :src="image.preview" :alt="`Preview Gambar ${index + 1}`" class="max-w-xs h-auto rounded-md shadow-md w-24 h-24 object-cover" />
                                <TextInput
                                    :id="`color-${index}`"
                                    type="text"
                                    class="block w-full"
                                    v-model="image.color"
                                    :placeholder="`Warna untuk Gambar ${index + 1} (Opsional)`"
                                />
                                <DangerButton type="button" @click="removeImage(index)">Hapus</DangerButton>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                Tambah Produk
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    categories: Array,
});

const form = useForm({
    category_id: '',
    name: '',
    description: '',
    price: '',
    stock: '',
    images: [], // Change to array for multiple images
});

const handleImageUpload = (event) => {
    form.images = []; // Clear previous images
    for (const file of event.target.files) {
        form.images.push({
            file: file,
            color: '',
            preview: URL.createObjectURL(file),
        });
    }
};

const removeImage = (index) => {
    form.images.splice(index, 1);
};

const submit = () => {
    form.post(route('admin.products.store'), {
        forceFormData: true, // Penting untuk upload file
        onSuccess: () => {
            form.reset();
            form.images = []; // Reset images array
        },
    });
};
</script>