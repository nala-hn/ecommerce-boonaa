<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <AdminLayout>
        <Head title="Admin Dashboard" />
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
        </template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h1 class="text-3xl font-bold mb-8">Selamat Datang, Admin!</h1>
                        <p class="text-gray-600">Ini adalah halaman dashboard admin Anda. Anda dapat mengelola produk, kategori, pesanan, dan diskon dari sini.</p>
                        <!-- Tambahkan konten dashboard admin di sini -->
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>