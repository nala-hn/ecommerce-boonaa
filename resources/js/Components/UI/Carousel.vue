<template>
    <div class="relative w-full overflow-hidden">
        <div class="flex transition-transform duration-500 ease-in-out" :style="{ transform: `translateX(-${currentIndex * 100}%)` }">
            <div v-for="(image, index) in images" :key="index" class="w-full flex-shrink-0">
                <img :src="image.src" :alt="image.alt" class="w-full h-[600px] object-cover">
            </div>
        </div>

        <!-- Navigation dots -->
        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
            <button
                v-for="(image, index) in images"
                :key="index"
                @click="goToSlide(index)"
                :class="['w-3 h-3 rounded-full', currentIndex === index ? 'bg-white' : 'bg-gray-400']"
            ></button>
        </div>

        <!-- Navigation arrows -->
        <button @click="prevSlide" class="absolute top-1/2 left-4 transform -translate-y-1/2 bg-white bg-opacity-50 p-2 rounded-full text-gray-800 hover:bg-opacity-75 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
        <button @click="nextSlide" class="absolute top-1/2 right-4 transform -translate-y-1/2 bg-white bg-opacity-50 p-2 rounded-full text-gray-800 hover:bg-opacity-75 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    images: {
        type: Array,
        required: true,
        default: () => [],
    },
    interval: {
        type: Number,
        default: 5000, // 5 seconds
    },
});

const currentIndex = ref(0);
let carouselInterval;

const nextSlide = () => {
    currentIndex.value = (currentIndex.value + 1) % props.images.length;
};

const prevSlide = () => {
    currentIndex.value = (currentIndex.value - 1 + props.images.length) % props.images.length;
};

const goToSlide = (index) => {
    currentIndex.value = index;
};

const startCarousel = () => {
    if (props.images.length > 1) {
        carouselInterval = setInterval(nextSlide, props.interval);
    }
};

const stopCarousel = () => {
    clearInterval(carouselInterval);
};

onMounted(() => {
    startCarousel();
});

onUnmounted(() => {
    stopCarousel();
});
</script>

<style scoped>
/* Tambahkan styling khusus untuk Carousel.vue di sini jika diperlukan */
</style>