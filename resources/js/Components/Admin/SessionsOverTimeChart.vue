<script setup>
import { ref, watch } from 'vue';
import VueApexCharts from 'vue3-apexcharts';

const props = defineProps({
  chartData: {
    type: Object,
    required: true,
  },
});

const chartOptions = ref({
  chart: {
    id: 'sessions-over-time',
    toolbar: {
      show: false,
    },
  },
  colors: ['#EC4899'],
  xaxis: {
    categories: [],
  },
  stroke: {
    curve: 'smooth',
  },
  dataLabels: {
    enabled: false,
  },
});

const series = ref([
  {
    name: 'Sessions',
    data: [],
  },
]);

watch(
  () => props.chartData,
  (newData) => {
    if (newData) {
      chartOptions.value = {
        ...chartOptions.value,
        xaxis: {
          categories: newData.labels,
        },
      };
      series.value = [
        {
          name: 'Sessions',
          data: newData.data,
        },
      ];
    }
  },
  { immediate: true, deep: true }
);
</script>

<template>
  <div class="bg-white p-6 rounded-lg shadow-sm">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Sessions Over Time</h3>
    <VueApexCharts type="line" :options="chartOptions" :series="series" height="350" />
  </div>
</template>