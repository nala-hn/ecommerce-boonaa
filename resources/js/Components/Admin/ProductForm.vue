<script setup>
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import ConfirmationModal from '@/Components/ConfirmationModal.vue';

const props = defineProps({
    product: {
        type: Object,
        default: null,
    },
    categories: {
        type: Array,
        required: true,
    },
    show: Boolean,
});

const emit = defineEmits(['submit', 'cancel']);

const form = useForm({
    name: props.product ? props.product.name : '',
    description: props.product ? props.product.description : '',
    price: props.product ? props.product.price : '',
    category_id: props.product ? props.product.category_id : '',
    new_images: [],
    existing_images: (props.product && Array.isArray(props.product.images)) ? props.product.images.map(img => ({ ...img, _destroy: false })) : [],
});


const showDeleteImageModal = ref(false);
const imageToDeleteIndex = ref(null);

const openDeleteImageConfirmation = (index) => {
    imageToDeleteIndex.value = index;
    showDeleteImageModal.value = true;
};

const closeDeleteImageModal = () => {
    imageToDeleteIndex.value = null;
    showDeleteImageModal.value = false;
};

const confirmImageDeletion = () => {
    if (imageToDeleteIndex.value !== null) {
        form.existing_images[imageToDeleteIndex.value]._destroy = true;
        closeDeleteImageModal();
    }
};

const handleNewImageUpload = (event) => {
    for (const file of event.target.files) {
        form.new_images.push({ file: file, color: '', stock: 0 });
    }
};

const removeNewImage = (index) => {
    form.new_images.splice(index, 1);
};

const submitForm = () => {
    if (props.product) {
        const data = {
            ...form.data(),
            _method: 'put',
        };

        router.post(route('admin.products.update', props.product.id), data, {
            onSuccess: () => {
                form.reset();
                emit('submit');
            },
        });
    } else {
        form.post(route('admin.products.store'), {
            onSuccess: () => {
                form.reset();
                emit('submit');
            },
        });
    }
};

const cancelForm = () => {
    form.reset();
    emit('cancel');
};

const createImagePreviewUrl = (file) => {
    return URL.createObjectURL(file);
};

</script>

<template>
    <form @submit.prevent="submitForm">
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
                class="mt-1 block w-full border-gray-300 focus:border-pink-800 focus:ring-pink-800 rounded-md shadow-sm"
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
                step="0.01"
            />
            <InputError class="mt-2" :message="form.errors.price" />
        </div>


        <div class="mb-4">
            <InputLabel for="category_id" value="Kategori" />
            <select
                id="category_id"
                class="mt-1 block w-full border-gray-300 focus:border-pink-800 focus:ring-pink-800 rounded-md shadow-sm"
                v-model="form.category_id"
                required
            >
                <option value="">Pilih Kategori</option>
                <option v-for="category in categories" :key="category.id" :value="category.id">
                    {{ category.name }}
                </option>
            </select>
            <InputError class="mt-2" :message="form.errors.category_id" />
        </div>

        <div class="mb-4">
            <InputLabel for="images" value="Gambar Produk" />
            <input
                id="images"
                type="file"
                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                @change="handleNewImageUpload"
                multiple
            />
            <InputError class="mt-2" :message="form.errors.new_images" />
            <InputError v-if="form.errors['new_images.0.file']" class="mt-2" :message="form.errors['new_images.0.file']" />
        </div>

        <div v-if="form.new_images.length > 0" class="mb-4">
            <h4 class="text-md font-medium text-gray-700 mb-2">Gambar Baru:</h4>
            <div v-for="(image, index) in form.new_images" :key="index" class="flex items-center space-x-4 mb-2">
                <img :src="createImagePreviewUrl(image.file)" class="w-20 h-20 object-cover rounded-md" />
                <TextInput
                    type="text"
                    v-model="image.color"
                    placeholder="Warna (opsional)"
                    class="w-1/3"
                />
                <TextInput
                    type="number"
                    v-model="image.stock"
                    placeholder="Stok"
                    class="w-1/4"
                />
                <button type="button" @click="removeNewImage(index)" class="text-red-600 hover:text-red-900">Hapus</button>
            </div>
        </div>

        <div v-if="Array.isArray(form.existing_images) && form.existing_images.length > 0" class="mb-4">
            <h4 class="text-md font-medium text-gray-700 mb-2">Gambar Tersedia:</h4>
            <template v-for="(image, index) in form.existing_images" :key="image ? image.id : index">
                <div v-if="image && !image._destroy" class="flex items-center space-x-4 mb-2">
                    <img :src="image.path" class="w-20 h-20 object-cover rounded-md" />
                    <TextInput
                        type="text"
                        v-model="image.color"
                        placeholder="Warna (opsional)"
                        class="w-1/3"
                    />
                    <TextInput
                        type="number"
                        v-model="image.stock"
                        placeholder="Stok"
                        class="w-1/4"
                    />
                    <button type="button" @click="openDeleteImageConfirmation(index)" class="text-red-600 hover:text-red-900">Hapus</button>
                </div>
            </template>
        </div>

        <div class="flex items-center justify-end mt-4">
            <SecondaryButton @click="cancelForm" class="mr-2">Batal</SecondaryButton>
            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                {{ product ? 'Update Produk' : 'Simpan Produk' }}
            </PrimaryButton>
        </div>
    </form>

    <ConfirmationModal
        :show="showDeleteImageModal"
        title="Hapus Gambar"
        message="Apakah Anda yakin ingin menghapus gambar ini? Tindakan ini akan menghapus gambar secara permanen saat produk diupdate."
        @close="closeDeleteImageModal"
        @confirm="confirmImageDeletion"
    />
</template>