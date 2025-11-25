<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div
            class="bg-white rounded-lg shadow-xl w-11/12 max-w-4xl mx-auto p-6 px-12 relative flex flex-col">
            <button @click="closeModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <h3 class="text-xl font-semibold mb-4">Tambah Ke Keranjang</h3>

            <div class="flex flex-col flex-grow items-center justify-center">
                <div v-if="product" class="flex flex-row items-start w-full gap-x-8">
                    <div class="w-2/5">
                        <img ref="mainImageRef" @load="updatePickerSize" :src="selectedVariant ? selectedVariant.path : 'https://via.placeholder.com/300'"
                            :alt="product.name" class="w-full h-auto object-cover rounded-md">
                    </div>
                    <div class="w-3/5 flex flex-col">
                        <p class="font-semibold text-xxl">{{ product.name }}</p>
                        <div class="mt-1">
                            <span v-if="product.active_discount" class="text-gray-500 line-through mr-2">{{
                                formatCurrency(product.price) }}</span>
                            <span class="font-bold text-gray-900">{{ formatCurrency(product.discounted_price) }}</span>
                        </div>
                        <p v-if="selectedVariant" class="text-sm text-gray-600 mt-1">Stok: {{ selectedVariant.stock }}
                        </p>
                        <p v-if="selectedVariant" class="text-sm text-gray-600 mt-1">color: {{ selectedVariant.color }}
                        </p>

                        <div class="flex items-center mb-6 mt-6">
                            <button @click="decrementQuantity"
                                class="px-3 py-1 border rounded rounded-full hover:bg-gray-100">-</button>
                            <input type="text" :value="quantity"
                                class="w-12 text-center border-t border-b outline-none border-none" readonly>
                            <button @click="incrementQuantity"
                                :disabled="quantity >= (selectedVariant ? selectedVariant.stock : 0)"
                                class="px-3 py-1 border rounded rounded-full hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">+</button>
                        </div>

                    </div>
                </div>

                <div v-if="product && product.images && product.images.length > 1" class="my-4 md:my-6 w-full">
                    <div class="flex flex-wrap gap-2 items-center justify-center">
                        <div v-for="image in product.images" :key="image.id" class="text-center">
                            <button @click="selectVariant(image)" :disabled="image.stock === 0" :style="pickerSize" :class="[
                                'rounded-md border-2 overflow-hidden',
                                selectedVariant && selectedVariant.id === image.id ? 'border-indigo-500 ring-2 ring-indigo-500' : 'border-gray-300',
                                image.stock === 0 ? 'opacity-50 cursor-not-allowed' : '',
                                'focus:outline-none transition-all duration-200'
                            ]" :title="`${image.color} - Stok: ${image.stock}`">
                                <img :src="image.path" :alt="image.color" class="w-full h-full object-cover">
                            </button>
                        </div>
                    </div>
                </div>

                <button @click="addToCart" :disabled="!selectedVariant || selectedVariant.stock === 0"
                    class="w-full bg-[#F3C0D0] text-white py-2 px-4 mb-4 rounded-md hover:bg-[#E9C4D0] transition duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                    {{ (selectedVariant && selectedVariant.stock > 0) ? 'Tambah Ke Keranjang' : 'Stok Habis' }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, watch, computed, inject, nextTick } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    product: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['close', 'add-to-cart']);

const quantity = ref(1);
const selectedVariant = ref(null);
const mainImageRef = ref(null);
const pickerSize = ref({ width: '48px', height: '48px' });

const updatePickerSize = async () => {
    await nextTick();
    if (mainImageRef.value) {
        const mainImageWidth = mainImageRef.value.clientWidth;
        const newSize = mainImageWidth * 0.4;
        pickerSize.value = {
            width: `${newSize}px`,
            height: `${newSize}px`,
        };
    }
};

const selectVariant = (image) => {
    if (image.stock > 0) {
        selectedVariant.value = image;
        if (quantity.value > image.stock) {
            quantity.value = image.stock;
        }
    }
};


const availableColors = computed(() => {
    if (props.product && props.product.images) {
        return props.product.images.map(image => image.color);
    }
    return [];
});

watch(() => props.show, (newVal) => {
    if (newVal) {
        quantity.value = 1;
        if (props.product && props.product.images && props.product.images.length > 0) {
            selectVariant(props.product.images[0]);
        } else {
            selectedVariant.value = null;
        }
        updatePickerSize();
    }
});

watch(() => props.product, () => {
    updatePickerSize();
}, { deep: true });

const incrementQuantity = () => {
    if (selectedVariant.value && quantity.value < selectedVariant.value.stock) {
        quantity.value++;
    }
};

const decrementQuantity = () => {
    if (quantity.value > 1) {
        quantity.value--;
    }
};

const closeModal = () => {
    emit('close');
};

const addToCart = () => {
    if (props.product) {
        emit('add-to-cart', {
            product: props.product,
            quantity: quantity.value,
            selectedVariant: selectedVariant.value,
            priceAtTimeOfAdding: props.product.discounted_price,
        });
    }
    closeModal();
};
const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value);
};
</script>

<style scoped></style>