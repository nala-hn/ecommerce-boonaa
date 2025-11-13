<template>
    <Head title="Customer Preferences" />

    <PreferenceModal :show="showModal" @close="closeModal">
        <div class="p-6">
            <h1 class="text-3xl font-bold text-center mb-8">Pilih Preferensi Anda</h1>
            <p class="text-center text-gray-600 mb-10">Bantu kami merekomendasikan produk terbaik untuk Anda dengan memilih preferensi di bawah ini.</p>

            <form @submit.prevent="submitPreferences" class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
                <div class="mb-6">
                    <h3 class="text-xl font-semibold mb-4">Warna Favorit</h3>
                    <div class="flex flex-wrap gap-4">
                        <label v-for="color in availableColors" :key="color" class="inline-flex items-center">
                            <input type="checkbox" v-model="form.colors" :value="color" class="form-checkbox text-indigo-600">
                            <span class="ml-2 text-gray-700">{{ color }}</span>
                        </label>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-xl font-semibold mb-4">Gaya Pakaian</h3>
                    <div class="flex flex-wrap gap-4">
                        <label v-for="style in availableStyles" :key="style" class="inline-flex items-center">
                            <input type="checkbox" v-model="form.styles" :value="style" class="form-checkbox text-indigo-600">
                            <span class="ml-2 text-gray-700">{{ style }}</span>
                        </label>
                    </div>
                </div>

                <div class="text-center">
                    <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                        Simpan Preferensi
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </PreferenceModal>
</template>

<script setup>
import PreferenceModal from '@/Components/Partials/PreferenceModal.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const form = useForm({
    colors: [],
    styles: [],
});

const showModal = ref(true); // Show modal by default when this page is loaded

const availableColors = ref(['Merah', 'Biru', 'Hijau', 'Kuning', 'Hitam', 'Putih', 'Abu-abu', 'Coklat']);
const availableStyles = ref(['Casual', 'Formal', 'Sporty', 'Bohemian', 'Vintage', 'Minimalist', 'Streetwear']);

const submitPreferences = () => {
    console.log('User Preferences:', form.colors, form.styles);
    form.post(route('profile.edit'), { // Redirect to profile after saving preferences
        onSuccess: () => {
            alert('Preferensi Anda telah disimpan!');
            closeModal();
        },
        onError: (errors) => {
            console.error('Error saving preferences:', errors);
            alert('Gagal menyimpan preferensi. Silakan coba lagi.');
        }
    });
};

const closeModal = () => {
    showModal.value = false;
    router.visit(route('profile.edit')); // Redirect to profile page after closing modal
};
</script>

<style scoped>
/* Tambahkan styling khusus untuk Preferences.vue di sini jika diperlukan */
</style>