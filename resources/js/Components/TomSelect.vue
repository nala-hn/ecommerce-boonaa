<script setup>
import { onMounted, ref, watch } from 'vue';
import Tom from 'tom-select';

const props = defineProps({
  modelValue: {
    type: [String, Number, Array],
    default: null,
  },
  options: {
    type: Array,
    default: () => [],
  },
  placeholder: {
    type: String,
    default: 'Select an option...',
  },
  multiple: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['update:modelValue']);

const selectElement = ref(null);
let tomSelect = null;

onMounted(() => {
  tomSelect = new Tom(selectElement.value, {
    create: false,
    sortField: {
      field: "text",
      direction: "asc"
    },
    placeholder: props.placeholder,
    options: props.options,
    items: props.modelValue,
    plugins: props.multiple ? ['remove_button'] : [],
    onChange: (value) => {
      emit('update:modelValue', value);
    },
  });
});

watch(() => props.modelValue, (newValue) => {
  if (tomSelect && JSON.stringify(newValue) !== JSON.stringify(tomSelect.items)) {
    tomSelect.setValue(newValue, true); // silent = true to prevent re-emitting
  }
});
</script>

<template>
  <select ref="selectElement" :multiple="multiple">
    <option v-for="option in options" :key="option.value" :value="option.value">
      {{ option.text }}
    </option>
  </select>
</template>

<style>
@import 'tom-select/dist/css/tom-select.css';

.ts-control {
  border-radius: 0.375rem;
  border-color: #d1d5db;
}
.ts-control:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 0 1px #4f46e5;
}
</style>