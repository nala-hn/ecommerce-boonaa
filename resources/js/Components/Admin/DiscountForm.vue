<script setup>
import { useForm } from '@inertiajs/vue3';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    discount: {
        type: Object,
        default: null,
    },
    show: Boolean,
});

const emit = defineEmits(['submit', 'cancel']);

const form = useForm({
    code: props.discount ? props.discount.code : '',
    type: props.discount ? props.discount.type : 'percentage',
    value: props.discount ? props.discount.value : '',
    valid_from: props.discount ? props.discount.valid_from : '',
    valid_to: props.discount ? props.discount.valid_to : '',
});

const submitForm = () => {
    if (props.discount) {
        form.put(route('admin.discounts.update', props.discount.id), {
            onSuccess: () => {
                form.reset();
                emit('submit');
            },
        });
    } else {
        form.post(route('admin.discounts.store'), {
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
            <InputLabel for="code" value="Kode Diskon" />
            <TextInput
                id="code"
                type="text"
                class="mt-1 block w-full"
                v-model="form.code"
                required
                autofocus
            />
            <InputError class="mt-2" :message="form.errors.code" />
        </div>

        <div class="mb-4">
            <InputLabel for="type" value="Tipe Diskon" />
            <select
                id="type"
                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                v-model="form.type"
                required
            >
                <option value="percentage">Persentase</option>
                <option value="fixed">Nominal</option>
            </select>
            <InputError class="mt-2" :message="form.errors.type" />
        </div>

        <div class="mb-4">
            <InputLabel for="value" value="Nilai Diskon" />
            <TextInput
                id="value"
                type="number"
                class="mt-1 block w-full"
                v-model="form.value"
                required
                step="0.01"
            />
            <InputError class="mt-2" :message="form.errors.value" />
        </div>

        <div class="mb-4">
            <InputLabel for="valid_from" value="Berlaku Dari" />
            <TextInput
                id="valid_from"
                type="date"
                class="mt-1 block w-full"
                v-model="form.valid_from"
                required
            />
            <InputError class="mt-2" :message="form.errors.valid_from" />
        </div>

        <div class="mb-4">
            <InputLabel for="valid_to" value="Berlaku Hingga" />
            <TextInput
                id="valid_to"
                type="date"
                class="mt-1 block w-full"
                v-model="form.valid_to"
                required
            />
            <InputError class="mt-2" :message="form.errors.valid_to" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <SecondaryButton @click="cancelForm" class="mr-2">Batal</SecondaryButton>
            <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                {{ discount ? 'Update Diskon' : 'Simpan Diskon' }}
            </PrimaryButton>
        </div>
    </form>
</template>