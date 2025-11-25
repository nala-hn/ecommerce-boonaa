<template>
    <MainLayout>
        <div class="container mx-auto px-4 py-12">
            <div class="max-w-3xl mx-auto bg-white p-8 pt-16 rounded-lg shadow-lg">
                <div
                    class="p-8 bg-pink-100 mb-8 rounded-2xl flex flex-col md:flex-row items-center text-center md:text-left">
                    <div class="w-full md:w-2/3 mb-4 md:mb-0 md:pr-8">
                        <h1 class="text-xl md:text-3xl font-bold mb-2 text-gray-800">Satu Langkah Lagi!</h1>
                        <p class="text-gray-600">Lengkapi profil Anda untuk pengalaman belanja yang lebih personal.</p>
                    </div>
                    <div class="w-full md:w-1/3 flex justify-center md:justify-end">
                        <img :src="completeProfileImage" alt="Ilustrasi Melengkapi Profil"
                            class="w-32 md:w-48 h-auto rounded-lg">
                    </div>
                </div>
                <form @submit.prevent="submitProfile">
                    <!-- Informasi Kontak & Alamat -->
                    <section class="mb-10">
                        <h2 class="text-xl font-semibold mb-6 border-b pb-3 text-gray-700">Informasi Kontak & Alamat
                        </h2>
                        <div class="my-6">
                            <InputLabel for="phone" value="Nomor Telepon" required />
                            <TextInput id="phone" type="tel" class="mt-1 block w-full" v-model="form.phone" required />
                            <InputError class="mt-2" :message="form.errors.phone" />
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <InputLabel for="shipping_address" value="Alamat Lengkap" required />
                                <textarea id="shipping_address" v-model="form.shipping_address" rows="3"
                                    class="mt-1 block w-full border-gray-300 focus:border-pink-800 focus:ring-pink-800 rounded-md shadow-sm"
                                    required></textarea>
                                <InputError class="mt-2" :message="form.errors.shipping_address" />
                            </div>
                            <div>
                                <InputLabel for="shipping_province" value="Provinsi" required />
                                <TextInput id="shipping_province" type="text" class="mt-1 block w-full"
                                    v-model="form.shipping_province" required />
                                <InputError class="mt-2" :message="form.errors.shipping_province" />
                            </div>
                            <div>
                                <InputLabel for="shipping_city" value="Kota/Kabupaten" required />
                                <TextInput id="shipping_city" type="text" class="mt-1 block w-full"
                                    v-model="form.shipping_city" required />
                                <InputError class="mt-2" :message="form.errors.shipping_city" />
                            </div>
                            <div>
                                <InputLabel for="shipping_district" value="Kecamatan" required />
                                <TextInput id="shipping_district" type="text" class="mt-1 block w-full"
                                    v-model="form.shipping_district" required />
                                <InputError class="mt-2" :message="form.errors.shipping_district" />
                            </div>
                            <div>
                                <InputLabel for="shipping_postal_code" value="Kode Pos" required />
                                <TextInput id="shipping_postal_code" type="text" class="mt-1 block w-full"
                                    v-model="form.shipping_postal_code" required />
                                <InputError class="mt-2" :message="form.errors.shipping_postal_code" />
                            </div>
                        </div>
                    </section>

                    <!-- Preferensi Gaya -->
                    <section>
                        <h2 class="text-xl font-semibold mb-4 border-b pb-3 text-gray-700">Preferensi Gaya Anda</h2>

                        <!-- Progress Bar -->
                        <div class="w-full bg-gray-200 rounded-full h-2.5 mb-6">
                            <div class="bg-pink-800 h-2.5 rounded-full"
                                :style="{ width: (currentStep / totalSteps * 100) + '%' }"></div>
                        </div>

                        <div class="space-y-6">
                            <div v-if="currentStep === 1">
                                <InputLabel value="Warna Favorit (Pilih beberapa)" />
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-2">
                                    <label v-for="color in preferenceOptions.colors" :key="color.value"
                                        class="flex items-center space-x-2 p-2 rounded-md hover:bg-gray-50 cursor-pointer">
                                        <input type="checkbox" :value="color.value" v-model="form.favorite_colors"
                                            class="rounded border-gray-300 text-pink-800 shadow-sm focus:ring-pink-800">
                                        <span>{{ color.label }}</span>
                                    </label>
                                </div>
                            </div>

                            <div v-if="currentStep === 2">
                                <InputLabel value="Style yang Disukai (Pilih beberapa)" />
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-2">
                                    <label v-for="style in preferenceOptions.styles" :key="style.value"
                                        class="flex items-center space-x-2 p-2 rounded-md hover:bg-gray-50 cursor-pointer">
                                        <input type="checkbox" :value="style.value" v-model="form.preferred_styles"
                                            class="rounded border-gray-300 text-pink-800 shadow-sm focus:ring-pink-800">
                                        <span>{{ style.label }}</span>
                                    </label>
                                </div>
                            </div>

                            <div v-if="currentStep === 3">
                                <InputLabel value="Jenis Pakaian Favorit (Pilih beberapa)" />
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-2">
                                    <label v-for="clothing in preferenceOptions.clothingTypes" :key="clothing.value"
                                        class="flex items-center space-x-2 p-2 rounded-md hover:bg-gray-50 cursor-pointer">
                                        <input type="checkbox" :value="clothing.value"
                                            v-model="form.favorite_clothing_types"
                                            class="rounded border-gray-300 text-pink-800 shadow-sm focus:ring-pink-800">
                                        <span>{{ clothing.label }}</span>
                                    </label>
                                </div>
                            </div>

                            <div v-if="currentStep === 4">
                                <InputLabel value="Ukuran / Fit yang Disukai" />
                                <div class="flex flex-wrap gap-4 mt-2">
                                    <label v-for="fit in preferenceOptions.fits" :key="fit.value"
                                        class="flex items-center space-x-2 p-2 rounded-md hover:bg-gray-50 cursor-pointer">
                                        <input type="radio" :value="fit.value" v-model="form.preferred_fit"
                                            class="text-pink-800 focus:ring-pink-800">
                                        <span>{{ fit.label }}</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Wizard Navigation -->
                        <div class="mt-8 flex justify-between">
                            <SecondaryButton @click="prevStep" v-if="currentStep > 1">
                                Kembali
                            </SecondaryButton>
                            <div v-else></div> 

                            <PrimaryButton @click="nextStep" v-if="currentStep < totalSteps">
                                Berikutnya
                            </PrimaryButton>
                        </div>
                    </section>

                    <div class="mt-10 flex justify-end" v-if="currentStep === totalSteps">
                        <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            Simpan Profil & Lanjutkan
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import completeProfileImage from '@/assets/images/Completed-amico.png';
import MainLayout from '@/Components/Layout/MainLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const currentStep = ref(1);
const totalSteps = 4;

const nextStep = () => {
    if (currentStep.value < totalSteps) {
        currentStep.value++;
    }
};

const prevStep = () => {
    if (currentStep.value > 1) {
        currentStep.value--;
    }
};

const form = useForm({
    phone: '',
    shipping_address: '',
    shipping_province: '',
    shipping_city: '',
    shipping_district: '',
    shipping_postal_code: '',
    favorite_colors: [],
    preferred_styles: [],
    favorite_clothing_types: [],
    preferred_fit: null,
});

const preferenceOptions = {
    colors: [
        { value: 'hitam', label: 'Hitam' }, { value: 'putih', label: 'Putih' }, { value: 'abu-abu', label: 'Abu-abu' }, { value: 'cokelat', label: 'Cokelat' },
        { value: 'beige', label: 'Beige' }, { value: 'merah', label: 'Merah' }, { value: 'biru', label: 'Biru' }, { value: 'kuning', label: 'Kuning' },
        { value: 'hijau', label: 'Hijau' }, { value: 'oranye', label: 'Oranye' }, { value: 'pink_muda', label: 'Pink Muda' }, { value: 'biru_muda', label: 'Biru Muda' },
        { value: 'mint', label: 'Mint' }, { value: 'lavender', label: 'Lavender' }, { value: 'hijau_olive', label: 'Hijau Olive' }, { value: 'terracotta', label: 'Terracotta' },
    ],
    styles: [
        { value: 'kasual', label: 'Kasual' }, { value: 'formal', label: 'Formal' }, { value: 'smart_casual', label: 'Smart Casual' }, { value: 'streetwear', label: 'Streetwear' },
        { value: 'minimalis', label: 'Minimalis' }, { value: 'vintage', label: 'Vintage' }, { value: 'bohemian', label: 'Bohemian' }, { value: 'sporty', label: 'Sporty' },
    ],
    clothingTypes: [
        { value: 'kemeja', label: 'Kemeja' }, { value: 'kaos', label: 'Kaos' }, { value: 'blus', label: 'Blus' }, { value: 'sweater', label: 'Sweater' },
        { value: 'hoodie', label: 'Hoodie' }, { value: 'jeans', label: 'Jeans' }, { value: 'celana_kain', label: 'Celana Kain' }, { value: 'rok', label: 'Rok' },
        { value: 'jaket', label: 'Jaket' }, { value: 'blazer', label: 'Blazer' }, { value: 'dress', label: 'Dress' }, { value: 'jumpsuit', label: 'Jumpsuit' }
    ],
    fits: [
        { value: 'slim_fit', label: 'Slim Fit' },
        { value: 'regular_fit', label: 'Regular Fit' },
        { value: 'loose_fit', label: 'Loose / Oversized Fit' },
    ],
};

const submitProfile = () => {
    form.post(route('profile.store'), {
        preserveScroll: true,
        onSuccess: () => {

        },
    });
};
</script>