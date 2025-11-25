<script setup>
import { computed } from 'vue';

const props = defineProps({
  title: String,
  value: String,
  change: Number,
  changeType: String,
  icon: String,
});

const changeColorClass = computed(() => {
  return props.changeType === 'increase' ? 'text-green-500' : 'text-red-500';
});

const changeIcon = computed(() => {
  return props.changeType === 'increase' ? '↑' : '↓';
});
</script>

<template>
  <div class="bg-white p-6 rounded-lg shadow-sm">
    <div class="flex items-center">
      <div class="bg-pink-100 p-3 rounded-full mr-4">
        <!-- You can use dynamic components or slots for icons later -->
        <svg v-if="icon === 'sales'" class="w-6 h-6 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        <svg v-if="icon === 'visitors'" class="w-6 h-6 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        <svg v-if="icon === 'orders'" class="w-6 h-6 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
      </div>
      <div>
        <p class="text-sm text-gray-500">{{ title }}</p>
        <div class="flex items-center">
          <p class="text-2xl font-bold">{{ value }}</p>
          <span :class="changeColorClass" class="ml-2 text-sm">
            {{ changeIcon }} {{ change }}%
          </span>
        </div>
      </div>
    </div>
  </div>
</template>