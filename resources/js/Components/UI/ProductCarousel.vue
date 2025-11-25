<template>
    <div class="relative group">
        <div
            ref="carousel"
            class="lg:flex lg:overflow-x-auto lg:gap-6 lg:pb-4 scrollbar-hide grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4"
        >
            <slot></slot>
        </div>
        <button v-if="showButtons" @click="scrollLeft" class="absolute top-1/2 left-0 transform -translate-y-1/2 bg-white bg-opacity-75 rounded-full p-2 shadow-md opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10 hidden lg:block">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
        <button v-if="showButtons" @click="scrollRight" class="absolute top-1/2 right-0 transform -translate-y-1/2 bg-white bg-opacity-75 rounded-full p-2 shadow-md opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10 hidden lg:block">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';

const carousel = ref(null);
const showButtons = ref(false);

const checkOverflow = () => {
    if (carousel.value) {
        showButtons.value = carousel.value.scrollWidth > carousel.value.clientWidth;
    }
};

onMounted(() => {
    checkOverflow();
    window.addEventListener('resize', checkOverflow);
});

onUnmounted(() => {
    window.removeEventListener('resize', checkOverflow);
});

const scrollLeft = () => {
    if (carousel.value) {
        carousel.value.scrollBy({ left: -300, behavior: 'smooth' });
    }
};

const scrollRight = () => {
    if (carousel.value) {
        carousel.value.scrollBy({ left: 300, behavior: 'smooth' });
    }
};
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>