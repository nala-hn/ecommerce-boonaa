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
const sidebarOpen = ref(false);
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100 flex">
            <AdminSidebar :isOpen="sidebarOpen" @toggle="sidebarOpen = !sidebarOpen" />

            <!-- Overlay -->
            <div v-if="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black opacity-50 z-10 md:hidden"></div>

            <div class="flex-1 flex flex-col min-w-0">
                <AdminHeader class="w-full">
                    <template #header>
                        <button @click="sidebarOpen = !sidebarOpen" class="md:hidden">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                            </svg>
                        </button>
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