<script setup>
import { ref, onMounted } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import StatCard from '@/Components/Admin/StatCard.vue';
import SessionsOverTimeChart from '@/Components/Admin/SessionsOverTimeChart.vue';
import ConversionChart from '@/Components/Admin/ConversionChart.vue';
import OnlineStoreSessions from '@/Components/Admin/OnlineStoreSessions.vue';
import UpgradeCard from '@/Components/Admin/UpgradeCard.vue';

const stats = ref(null);

const fetchStats = async () => {
    try {
        const response = await axios.get(route('admin.dashboard.stats'));
        stats.value = response.data;
    } catch (error) {
        console.error('Failed to fetch stats:', error);
    }
};

onMounted(fetchStats);
</script>

<template>
    <AdminLayout>

        <Head title="Admin Dashboard" />
        <template #header>
            <h2 class="text-pink-800 font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
        </template>
        <div class="py-12 m-6 bg-gray-50 rounded rounded-md">
            <div class="mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center space-x-4 mb-4 justify-end">
                    <select
                        class="form-select block w-lg pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option>This Month</option>
                        <option>Last Month</option>
                        <option>Last 3 Months</option>
                    </select>
                    <button class="bg-pink-800 text-white px-4 py-2 rounded-md shadow-sm hover:bg-pink-900">
                        Download Report
                    </button>
                </div>
                <div v-if="stats" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Stat Cards -->
                    <StatCard title="Total Sales" :value="stats.totalSales.value" :change="stats.totalSales.change"
                        :change-type="stats.totalSales.changeType" icon="sales" />
                    <StatCard title="Total Visitors" :value="stats.totalVisitors.value"
                        :change="stats.totalVisitors.change" :change-type="stats.totalVisitors.changeType"
                        icon="visitors" />
                    <StatCard title="Total Orders" :value="stats.totalOrders.value" :change="stats.totalOrders.change"
                        :change-type="stats.totalOrders.changeType" icon="orders" />

                    <!-- Main Content Area -->
                    <div class="lg:col-span-2 grid grid-cols-1 gap-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <OnlineStoreSessions :stats="stats.onlineStoreSessions" />
                            <UpgradeCard />
                        </div>
                        <SessionsOverTimeChart :chart-data="stats.sessionsOverTime" />
                    </div>

                    <div class="lg:col-span-1">
                        <ConversionChart :chart-data="stats.conversion" />
                    </div>
                </div>
                <div v-else class="text-center text-gray-500">
                    Loading stats...
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
