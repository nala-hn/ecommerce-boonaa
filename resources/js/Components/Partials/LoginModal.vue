<template>
    <Modal :show="show" @close="$emit('close')">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Login</h2>
            <form @submit.prevent="submit">
                <div class="mt-4">
                    <InputLabel for="email_phone" value="Email/Nomor HP Kamu" />
                    <TextInput
                        id="email_phone"
                        type="text"
                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        v-model="form.email_phone"
                        required
                        autofocus
                        autocomplete="username"
                    />
                    <InputError class="mt-2" :message="form.errors.email_phone" />
                </div>

                <div class="mt-4">
                    <InputLabel for="password" value="Kata Sandi" />
                    <TextInput
                        id="password"
                        type="password"
                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        v-model="form.password"
                        required
                        autocomplete="current-password"
                    />
                    <InputError class="mt-2" :message="form.errors.password" />
                </div>

                <div class="flex justify-center mt-6">
                    <button type="submit" :class="{ 'opacity-25': form.processing }" :disabled="form.processing" class="w-full bg-[#E0E0E0] text-gray-800 py-2 px-4 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-opacity-50">
                        Selanjutnya
                    </button>
                </div>
                <p class="text-sm text-gray-600 mt-4 text-center">Tidak punya akun? <a href="#" @click.prevent="$emit('show-register')" class="text-indigo-600 hover:text-indigo-900">Daftar Di Sini</a></p>
                <p class="text-xs text-gray-500 mt-2 text-center">This site is protected by reCAPTCHA and the Google <a href="#" class="text-indigo-600 hover:text-indigo-900">Privacy Policy</a> and <a href="#" class="text-indigo-600 hover:text-indigo-900">Terms of Service</a> apply.</p>
            </form>
        </div>
    </Modal>
</template>

<script setup>
import Modal from '@/Components/Modal.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    show: Boolean,
});

const emit = defineEmits(['close', 'show-register']);

const form = useForm({
    email_phone: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onSuccess: () => emit('close'),
        onFinish: () => form.reset('password'),
    });
};
</script>