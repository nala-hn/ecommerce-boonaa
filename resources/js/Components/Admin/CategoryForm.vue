<script setup>
import { useForm } from '@inertiajs/vue3';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    category: {
        type: Object,
        default: null,
    },
    show: Boolean,
});

const emit = defineEmits(['submit', 'cancel']);

const form = useForm({
    name: props.category ? props.category.name : '',
    description: props.category ? props.category.description : '',
});

const submitForm = () => {
    if (props.category) {
        form.put(route('admin.categories.update', props.category.id), {
            onSuccess: () => {
                form.reset();
                emit('submit');
            },
        });
    } else {
        form.post(route('admin.categories.store'), {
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

</script>

<template>
    <form @submit.prevent="submitForm">
        <div class="mb-4">
            <InputLabel for="name" value="Nama Kategori" />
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
            ></textarea>
            <InputError class="mt-2" :message="form.errors.description" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <SecondaryButton @click="cancelForm" class="mr-2">Batal</SecondaryButton>
            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                {{ category ? 'Update Kategori' : 'Simpan Kategori' }}
            </PrimaryButton>
        </div>
    </form>
</template>