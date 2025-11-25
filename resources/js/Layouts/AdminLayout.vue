<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, usePage } from '@inertiajs/vue3';
import AdminSidebar from '@/Components/Admin/Sidebar.vue';
import AdminHeader from '@/Components/Admin/Header.vue';
import AdminFooter from '@/Components/Admin/AdminFooter.vue';
import Notification from '@/Components/Notification.vue';

const showingNavigationDropdown = ref(false);
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100 flex">
            <AdminSidebar />

            <div class="flex-1 flex flex-col">
                <AdminHeader class="w-full">
                    <template #header>
                        <slot name="header" />
                    </template>
                </AdminHeader>


                <!-- Page Content -->
                <main class="flex-1">
                    <slot />
                </main>

                <AdminFooter />
            </div>
        </div>
        <Notification />
    </div>
</template>