<script setup>
import { Link } from '@inertiajs/vue3';
import BoonaaLogo from '@/assets/images/BOONAA_LOGO_MARK.jpg';

defineProps({
    isOpen: Boolean,
});
</script>

<template>
    <aside
        :class="[
            'w-64 bg-gray-800 text-white p-4 min-h-screen transition-transform transform',
            isOpen ? 'translate-x-0' : '-translate-x-full',
            'md:relative md:translate-x-0 fixed z-20'
        ]"
    >
        <div class="flex items-center justify-center mb-6">
            <Link :href="route('admin.dashboard')">
                <img :src="BoonaaLogo" alt="Boonaa Logo" class="block h-16 w-auto rounded-full" />
            </Link>
        </div>
        <nav class="pt-6">
            <ul>
                <li class="mb-2">
                    <Link :href="route('admin.dashboard')" :class="{'bg-pink-800': $page.url.startsWith('/admin/dashboard')}" class="block py-2 px-4 rounded hover:bg-pink-900 active:font-800">
                        Dashboard
                    </Link>
                </li>
                <li class="mb-2">
                    <Link :href="route('admin.products.index')" :class="{'bg-pink-800': $page.url.startsWith('/admin/products')}" class="block py-2 px-4 rounded hover:bg-pink-900">
                        Produk
                    </Link>
                </li>
                <li class="mb-2">
                    <Link :href="route('admin.categories.index')" :class="{'bg-pink-800': $page.url.startsWith('/admin/categories')}" class="block py-2 px-4 rounded hover:bg-pink-900">
                        Kategori
                    </Link>
                </li>
                <li class="mb-2">
                    <Link :href="route('admin.orders.index')" :class="{'bg-pink-800': $page.url.startsWith('/admin/orders')}" class="block py-2 px-4 rounded hover:bg-pink-900">
                        Pesanan
                    </Link>
                </li>
                <li class="mb-2">
                    <Link :href="route('admin.discounts.index')" :class="{'bg-pink-800': $page.url.startsWith('/admin/discounts')}" class="block py-2 px-4 rounded hover:bg-pink-900">
                        Diskon
                    </Link>
                </li>
            </ul>
        </nav>
    </aside>
</template>