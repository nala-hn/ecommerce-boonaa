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
    type: 'radialBar',
  },
  plotOptions: {
    radialBar: {
      hollow: {
        size: '70%',
      },
      dataLabels: {
        name: {
          show: false,
        },
        value: {
          fontSize: '2rem',
          fontWeight: 'bold',
          formatter: (val) => `${val}%`,
        },
      },
    },
  },
  colors: ['#EC4899'],
  labels: ['Conversion'],
  stroke: {
    lineCap: 'round',
  },
});

const series = ref([]);

watch(
  () => props.chartData,
  (newData) => {
    if (newData) {
      series.value = [newData.percentage];
    }
  },
  { immediate: true, deep: true }
);
</script>

<template>
  <div class="bg-white p-6 rounded-lg shadow-sm">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Conversion</h3>
    <VueApexCharts type="radialBar" :options="chartOptions" :series="series" height="350" />
    <div class="text-center mt-4">
        <div class="flex justify-center items-center space-x-8">
            <div>
                <p class="text-sm text-green-500 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                    Income
                </p>
                <p class="font-bold text-lg">${{ chartData.income?.toLocaleString() }}</p>
            </div>
            <div>
                <p class="text-sm text-red-500 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v4a1 1 0 102 0V7z"></path></svg>
                    Expenses
                </p>
                <p class="font-bold text-lg">${{ chartData.expenses?.toLocaleString() }}</p>
            </div>
        </div>
         <div class="mt-2 text-sm text-gray-500" v-if="chartData.change">
            <span :class="chartData.changeType === 'increase' ? 'text-green-500' : 'text-red-500'">
                {{ chartData.changeType === 'increase' ? '↑' : '↓' }} {{ chartData.change }}%
            </span>
            vs last month
        </div>
    </div>
  </div>
</template>