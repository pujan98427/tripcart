<template>
    <div>
        <canvas :id="chartId"></canvas>
    </div>
</template>

<script setup>
import { computed, onMounted, watch } from "vue";
import Chart from "chart.js/auto";

const props = defineProps({
    chartId: String,
    data: Array,
    labels: Array,
    label: String
});
const chartId = computed(() => props.chartId);
let chart = null;

const data = computed(() => [...props.data]);
const labels = computed(() => [...props.labels]);

watch([data, labels], () => {
    if (chart) {
        chart.destroy();
    }
    createChart();
});

onMounted(() => {
    createChart();
});

function createChart() {
    const ctx = document.getElementById(`${chartId.value}`).getContext("2d");
    chart = new Chart(ctx, {
        type: "line",
        data: {
            labels: props.labels,
            datasets: [{
                label: props.label,
                data: props.data,
                fill: false,
                borderColor: "rgb(75, 192, 192)",
                tension: 0.1,
                pointStyle: "circle",
                pointRadius: 10,
                pointHoverRadius: 15
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true
                    }
                },
                y: {
                    display: true,
                    title: {
                        display: true,
                        text: props.label+"s"
                    }
                }
            }
        }
    });
}
</script>
