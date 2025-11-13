<script setup>
import { ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

const show = ref(false);
const message = ref('');
const type = ref('success'); // Can be 'success', 'error', 'info', 'warning'

const page = usePage();

watch(() => page.props.flash, (newFlash) => {
    if (newFlash && newFlash.success) {
        message.value = newFlash.success;
        type.value = 'success';
        show.value = true;
        setTimeout(() => {
            show.value = false;
            page.props.flash.success = null; // Clear the flash message
        }, 3000);
    }
    // You can add more conditions for other flash message types (e.g., error, warning)
}, { deep: true });

</script>

<template>
    <Transition
        enter-active-class="transition ease-out duration-300"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-200"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
        <div v-if="show" :class="{
            'fixed bottom-4 right-4 p-4 rounded-md shadow-lg text-white z-50': true,
            'bg-green-500': type === 'success',
            'bg-red-500': type === 'error',
            'bg-blue-500': type === 'info',
            'bg-yellow-500': type === 'warning',
        }">
            {{ message }}
        </div>
    </Transition>
</template>