<script setup>
const props = defineProps({
  stats: Object,
});
</script>

<template>
  <div class="bg-white p-6 rounded-lg shadow-sm">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-lg font-semibold text-gray-800">Online Store Sessions</h3>
      <button class="text-sm text-blue-500 hover:underline">View Report</button>
    </div>
    <div class="flex items-center">
      <div class="bg-blue-100 p-3 rounded-full mr-4">
         <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
      </div>
      <div>
        <p class="text-sm text-gray-500">Visitors</p>
        <p class="text-2xl font-bold">{{ stats.visitors }}</p>
      </div>
    </div>
    <div class="mt-4 flex justify-around">
        <div>
            <p class="text-sm" :class="stats.changeType === 'increase' ? 'text-green-500' : 'text-red-500'">
                {{ stats.changeType === 'increase' ? '↑' : '↓' }} {{ stats.change }}%
            </p>
        </div>
        <div>
            <p class="text-gray-500">{{ stats.sessions }} sessions</p>
             <p class="text-sm" :class="stats.sessionsChangeType === 'increase' ? 'text-green-500' : 'text-red-500'">
                {{ stats.sessionsChangeType === 'increase' ? '↑' : '↓' }} {{ stats.sessionsChange }}%
            </p>
        </div>
    </div>
  </div>
</template>