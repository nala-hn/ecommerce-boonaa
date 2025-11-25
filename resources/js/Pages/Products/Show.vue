<template>
    <MainLayout>
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Product Images -->
                <div>
                    <img v-if="product.images && product.images.length > 0" :src="selectedVariant ? selectedVariant.path : ''" alt="Product Image" class="w-full h-auto rounded-lg shadow-md">
                    <div class="grid grid-cols-5 gap-2 mt-4">
                        <img v-for="image in product.images" :key="image.id" :src="image.path" @click="selectVariant(image)" class="w-full h-20 object-cover rounded-md cursor-pointer border-2" :class="{'border-gray-800': selectedVariant && selectedVariant.id === image.id}">
                    </div>
                </div>

                <!-- Product Details -->
                <div>
                    <h1 class="text-3xl font-bold mb-2">{{ product.name }}</h1>
                    <p class="text-gray-600 mb-4">{{ product.category.name }}</p>

                    <div class="mb-4">
                        <span v-if="product.active_discount" class="text-2xl text-gray-500 line-through mr-3">{{ formatCurrency(product.price) }}</span>
                        <span class="text-3xl font-bold text-gray-900">{{ formatCurrency(product.discounted_price) }}</span>
                    </div>

                    <p class="mb-6 whitespace-pre-line">{{ product.description }}</p>

                    <div class="flex items-center mb-6">
                        <label for="quantity" class="mr-4 font-semibold">Kuantitas:</label>
                        <input type="number" id="quantity" v-model="quantity" min="1" :max="selectedVariant ? selectedVariant.stock : 1" class="w-20 p-2 border rounded-md">
                        <span class="ml-4 text-gray-600">Stok: {{ selectedVariant ? selectedVariant.stock : 0 }}</span>
                    </div>

                    <button @click="addToCart" :disabled="!selectedVariant || selectedVariant.stock === 0" class="w-full bg-[#F3C0D0] text-white py-3 px-6 rounded-md hover:bg-[#E9C4D0] transition duration-300 disabled:opacity-50">
                        {{ (selectedVariant && selectedVariant.stock > 0) ? 'Tambahkan ke Keranjang' : 'Stok Habis' }}
                    </button>
                </div>
            </div>

            <!-- Recommendations -->
            <div v-if="recommendations && recommendations.length > 0" class="mt-16">
                <h2 class="text-2xl font-bold mb-4">Rekomendasi Untuk Anda</h2>
                <ProductCarousel>
                    <ProductCard v-for="rec in recommendations" :key="rec.id" :product="rec" class="w-72 flex-shrink-0" />
                </ProductCarousel>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref } from 'vue';
import MainLayout from '@/Components/Layout/MainLayout.vue';
import ProductCard from '@/Components/UI/ProductCard.vue';
import ProductCarousel from '@/Components/UI/ProductCarousel.vue';
import { useCartStore } from '@/Stores/cart';

const props = defineProps({
    product: Object,
    recommendations: Array,
});

const cart = useCartStore();
const selectedVariant = ref(props.product.images && props.product.images.length > 0 ? props.product.images[0] : null);
const quantity = ref(1);

const selectVariant = (image) => {
    selectedVariant.value = image;
    if (quantity.value > image.stock) {
        quantity.value = image.stock > 0 ? image.stock : 1;
    }
};

const addToCart = () => {
    if (!selectedVariant.value) return;
    cart.addItem(props.product, quantity.value, props.product.discounted_price, selectedVariant.value);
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