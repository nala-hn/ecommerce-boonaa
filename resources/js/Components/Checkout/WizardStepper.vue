<template>
    <div class="flex items-center justify-center space-x-4">
      <div v-for="(step, index) in steps" :key="index" class="flex items-center">
        <div
          class="flex items-center justify-center w-10 h-10 rounded-full"
          :class="{
            'bg-pink-800 text-white': currentStep >= index + 1,
            'bg-gray-300 text-gray-600': currentStep < index + 1,
          }"
        >
          {{ index + 1 }}
        </div>
        <div class="ml-2 text-sm font-medium" :class="{'text-pink-800': currentStep >= index+1}">{{ step.title }}</div>
        <div v-if="index < steps.length - 1" class="w-16 h-1 mx-2" :class="{'bg-pink-800': currentStep > index + 1, 'bg-gray-300': currentStep <= index+1}"></div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { defineProps } from 'vue';
  
  const props = defineProps({
    currentStep: {
      type: Number,
      required: true,
    },
    steps: {
      type: Array,
      required: true,
    },
  });
  </script>