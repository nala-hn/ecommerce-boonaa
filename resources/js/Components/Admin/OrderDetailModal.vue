<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    show: Boolean,
    order: Object,
});

const emit = defineEmits(['close', 'statusUpdated']);

const form = useForm({
    status: props.order ? props.order.status : '',
});

watch(() => props.order, (newOrder) => {
    if (newOrder) {
        form.status = newOrder.status;
    }
}, { immediate: true });

const updateStatus = () => {
    form.put(route('admin.orders.updateStatus', props.order.id), {
        preserveScroll: true,
        onSuccess: () => {
            emit('statusUpdated');
            emit('close');
        },
        onError: () => alert('Gagal memperbarui status pesanan.'),
    });
};

const close = () => {
    emit('close');
};
</script>

<template>
    <div v-if="order" class="p-6">
        <h2 class="text-lg font-medium text-gray-900 mb-4">Detail Pesanan #{{ order.id }}</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <p><strong>Pelanggan:</strong> {{ order.user ? order.user.name : 'N/A' }}</p>
                <p><strong>Email:</strong> {{ order.user ? order.user.email : 'N/A' }}</p>
                <p><strong>Total:</strong> {{ order.total_amount }}</p>
                <p><strong>Tanggal Pesanan:</strong> {{ new Date(order.created_at).toLocaleDateString() }}</p>
                <p><strong>Alamat Pengiriman:</strong> {{ order.shipping_address }}</p>
            </div>
            <div>
                <form @submit.prevent="updateStatus">
                    <div class="mb-4">
                        <InputLabel for="status" value="Status Pesanan" />
                        <select
                            id="status"
                            class="mt-1 block w-full border-gray-300 focus:border-pink-800 focus:ring-pink-800 rounded-md shadow-sm"
                            v-model="form.status"
                            required
                        >
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="shipped">Shipped</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.status" />
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        <SecondaryButton @click="close" class="mr-2">Batal</SecondaryButton>
                        <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            Update Status
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>

        <h4 class="text-md font-medium text-gray-900 mt-6 mb-3">Item Pesanan</h4>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Produk
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Jumlah
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Harga Satuan
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Subtotal
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="item in order.products" :key="item.id">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ item.name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ item.pivot.quantity }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(item.pivot.price) }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(item.pivot.quantity * item.pivot.price) }}</div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>