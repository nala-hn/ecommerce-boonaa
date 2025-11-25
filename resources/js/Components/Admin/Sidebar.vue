<script setup>
import { Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
</script>

<template>
    <aside class="w-64 bg-[#F3C0D0] text-white p-4 min-h-screen">
        <div class="flex items-center justify-center mb-6">
            <Link :href="route('admin.dashboard')">
                <ApplicationLogo class="block h-9 w-auto fill-current text-gray-200" />
            </Link>
        </div>
        <nav>
            <ul>
                <li class="mb-2">
                    <Link :href="route('admin.dashboard')" :class="{'bg-gray-700': $page.url.startsWith('/admin/dashboard')}" class="block py-2 px-4 rounded hover:bg-gray-700">
                        Dashboard
                    </Link>
                </li>
                <li class="mb-2">
                    <Link :href="route('admin.products.index')" :class="{'bg-gray-700': $page.url.startsWith('/admin/products')}" class="block py-2 px-4 rounded hover:bg-gray-700">
                        Produk
                    </Link>
                </li>
                <li class="mb-2">
                    <Link :href="route('admin.categories.index')" :class="{'bg-gray-700': $page.url.startsWith('/admin/categories')}" class="block py-2 px-4 rounded hover:bg-gray-700">
                        Kategori
                    </Link>
                </li>
                <li class="mb-2">
                    <Link :href="route('admin.orders.index')" :class="{'bg-gray-700': $page.url.startsWith('/admin/orders')}" class="block py-2 px-4 rounded hover:bg-gray-700">
                        Pesanan
                    </Link>
                </li>
                <li class="mb-2">
                    <Link :href="route('admin.discounts.index')" :class="{'bg-gray-700': $page.url.startsWith('/admin/discounts')}" class="block py-2 px-4 rounded hover:bg-gray-700">
                        Diskon
                    </Link>
                </li>
            </ul>
        </nav>
    </aside>
</template>