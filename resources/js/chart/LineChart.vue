<template>
  <div>
    <canvas id="lineChart"></canvas>
  </div>
</template>

<script setup>
import { onMounted, watch } from "vue";
import Chart from "chart.js/auto";

const props = defineProps({
    data: Array,
    labels: Array
});

let chart = null;

watch([props.data, props.labels], () => {
    if (chart) {
        chart.destroy();
    }
    createChart();
} );

onMounted(() => {
    createChart();
});

function createChart() {
    const ctx = document.getElementById("lineChart").getContext("2d");
    chart = new Chart(ctx, {
        type: "line",
        data: {
            labels: props.labels,
            datasets: [{
                label: "Booking for the month",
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
                        text : "Bookings"
                    }
                }
            },
        }
    });
}
</script>