<template>
    <MainLayout>
        <div class="container mx-auto px-4 py-8">
            <h1 class="text-3xl font-bold mb-8 text-center">Checkout</h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    <div class="mb-8">
                        <WizardStepper :steps="steps" :current-step="checkoutStore.step" />
                    </div>
                    <CustomerInformationStep v-if="checkoutStore.step === 1" @next="checkoutStore.nextStep" :current-step="checkoutStore.step" :total-steps="steps.length" />
                    <ShippingAddressStep v-if="checkoutStore.step === 2" @next="checkoutStore.nextStep" @prev="checkoutStore.prevStep" :current-step="checkoutStore.step" :total-steps="steps.length" />
                    <ShippingMethodStep v-if="checkoutStore.step === 3" @next="checkoutStore.nextStep" @prev="checkoutStore.prevStep" :current-step="checkoutStore.step" :total-steps="steps.length" />
                    <PaymentMethodStep v-if="checkoutStore.step === 4" @next="checkoutStore.nextStep" @prev="checkoutStore.prevStep" :current-step="checkoutStore.step" :total-steps="steps.length" />
                </div>

                <div class="lg:col-span-1">
                    <div class="sticky top-24">
                        <SummaryStep @submit="submitOrder" :current-step="checkoutStore.step" :total-steps="steps.length" />
                    </div>
                </div>
            </div>
        </div>
        <SuccessModal :show="showSuccessModal" @close="closeSuccessModal" />
    </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useCartStore } from '@/Stores/cart';
import { useCheckoutStore } from '@/Stores/checkout';
import MainLayout from '@/Components/Layout/MainLayout.vue';
import SuccessModal from '@/Components/UI/SuccessModal.vue';
import WizardStepper from '@/Components/Checkout/WizardStepper.vue';
import CustomerInformationStep from '@/Components/Checkout/CustomerInformationStep.vue';
import ShippingAddressStep from '@/Components/Checkout/ShippingAddressStep.vue';
import ShippingMethodStep from '@/Components/Checkout/ShippingMethodStep.vue';
import PaymentMethodStep from '@/Components/Checkout/PaymentMethodStep.vue';
import SummaryStep from '@/Components/Checkout/SummaryStep.vue';
import { router, usePage } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
    user: Object,
});

const cartStore = useCartStore();
const checkoutStore = useCheckoutStore();
const showSuccessModal = ref(false);

const steps = [
    { title: 'Informasi' },
    { title: 'Alamat' },
    { title: 'Pengiriman' },
    { title: 'Pembayaran' },
];

onMounted(() => {
    if (props.user) {
        checkoutStore.updateFormData({
            guest_name: props.user.name || '',
            guest_email: props.user.email || '',
            phone_number: props.user.phone || '',
            shipping_receiver_name: props.user.name || '',
            shipping_receiver_phone: props.user.phone || '',
            shipping_address: props.user.shipping_address || '',
            shipping_province: props.user.shipping_province || '',
            shipping_city: props.user.shipping_city || '',
            shipping_district: props.user.shipping_district || '',
            shipping_postal_code: props.user.shipping_postal_code || '',
        });
    }
});

const closeSuccessModal = () => {
    showSuccessModal.value = false;
    checkoutStore.reset();
    router.visit(route('landing'), {
        onSuccess: () => {
            cartStore.clearCart();
        }
    });
};

const submitOrder = async () => {
    const orderData = {
        ...checkoutStore.form,
        shipping_receiver_phone: checkoutStore.form.shipping_receiver_phone || null,
        shipping_notes: checkoutStore.form.shipping_notes || null,
        notes: checkoutStore.form.notes || null,
        products: cartStore.items.map(item => ({
            product_id: item.product.id,
            quantity: item.quantity,
            price: item.price,
        })),
        subtotal: cartStore.cartTotal,
        shipping_cost: 0, // This should be calculated based on the selected shipping method
        discount_amount: 0,
        total_amount: cartStore.cartTotal, // This should also include shipping
    };

    try {
        const response = await axios.post(route('orders.initiatePayment'), orderData);
        const snapToken = response.data.snap_token;

        window.snap.pay(snapToken, {
            onSuccess: function (result) {
                console.log('success', result);
                showSuccessModal.value = true;
            },
            onPending: function (result) {
                console.log('pending', result);
            },
            onError: function (result) {
                console.log('error', result);
                alert('Pembayaran gagal. Silakan coba lagi.');
            },
            onClose: function () {
                // Optional: handle when user closes the popup
            }
        });
    } catch (error) {
        console.error('Error initiating payment:', error);
        alert('Terjadi kesalahan saat memulai pembayaran. Silakan periksa kembali data Anda.');
    }
};
</script>