<template>
    <Modal :show="show" @close="$emit('close')">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Daftar</h2>
            <p class="text-sm text-gray-600 mb-4">Buat akun untuk menjadi anggota kami untuk mendapatkan poin, mendapatkan voucher gratis, dan mendengarkan berita kami lebih awal.</p>
            <form @submit.prevent="submit">
                <div>
                    <InputLabel for="name" value="Nama Lengkap Kamu" />
                    <TextInput
                        id="name"
                        type="text"
                        class="mt-1 block w-full"
                        v-model="form.name"
                        required
                        autofocus
                        autocomplete="name"
                    />
                    <InputError class="mt-2" :message="form.errors.name" />
                </div>

                <div class="mt-4">
                    <InputLabel for="email" value="Email kamu" />
                    <TextInput
                        id="email"
                        type="email"
                        class="mt-1 block w-full"
                        v-model="form.email"
                        required
                        autocomplete="username"
                    />
                    <InputError class="mt-2" :message="form.errors.email" />
                </div>

                <div class="mt-4">
                    <InputLabel for="password" value="Kata Sandi" />
                    <TextInput
                        id="password"
                        type="password"
                        class="mt-1 block w-full"
                        v-model="form.password"
                        required
                        autocomplete="new-password"
                    />
                    <InputError class="mt-2" :message="form.errors.password" />
                </div>

                <div class="mt-4">
                    <InputLabel for="password_confirmation" value="Ulangi Kata Sandi" />
                    <TextInput
                        id="password_confirmation"
                        type="password"
                        class="mt-1 block w-full"
                        v-model="form.password_confirmation"
                        required
                        autocomplete="new-password"
                    />
                    <InputError class="mt-2" :message="form.errors.password_confirmation" />
                </div>

                <div class="mt-4">
                    <InputLabel value="Ulang Tahun Saya (opsional)" />
                    <div class="flex space-x-2 mt-1">
                        <select v-model="form.birth_date.day" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-1/3">
                            <option value="">Tanggal</option>
                            <option v-for="day in 31" :key="day" :value="day">{{ day }}</option>
                        </select>
                        <select v-model="form.birth_date.month" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-1/3">
                            <option value="">Bulan</option>
                            <option v-for="(month, index) in months" :key="index" :value="index + 1">{{ month }}</option>
                        </select>
                        <select v-model="form.birth_date.year" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-1/3">
                            <option value="">Tahun</option>
                            <option v-for="year in years" :key="year" :value="year">{{ year }}</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-center mt-6">
                    <button type="submit" :class="{ 'opacity-25': form.processing }" :disabled="form.processing" class="w-full bg-[#E0E0E0] text-gray-800 py-2 px-4 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-opacity-50">
                        Buat akun baru
                    </button>
                </div>
                <p class="text-sm text-gray-600 mt-4 text-center">Sudah punya akun? <a href="#" @click.prevent="switchToLogin()" class="text-indigo-600 hover:text-indigo-900">Login Di Sini</a></p>
            </form>
        </div>
    </Modal>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import InputError from '@/Components/InputError.vue';
import { ref, computed } from 'vue';

const props = defineProps({
    show: Boolean,
});

const emit = defineEmits(['close', 'show-login']);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    birth_date: {
        day: '',
        month: '',
        year: '',
    },
});

const months = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];

const years = computed(() => {
    const currentYear = new Date().getFullYear();
    const yearsArray = [];
    for (let i = currentYear; i >= currentYear - 100; i--) {
        yearsArray.push(i);
    }
    return yearsArray;
});

const closeModal = () => {
    emit('close');
};

const switchToLogin = () => {
    emit('close');
    emit('show-login');
};

const submit = () => {
    form.post(route('register'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation');
            closeModal();
        },
    });
};
</script>