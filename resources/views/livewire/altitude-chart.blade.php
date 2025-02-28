<div
    x-data="chartComponent()"
    x-init="initializeChart()"
    class="altitude-chart-container before:!content-[none] rounded-lg border border-[rgb(var(--base-color-20))] px-4 pt-5 pb-3 mb-8">
    <div class="flex justify-center items-center gap-4">
        <span class="text-tc_sm text-[rgb(var(--base-color-100))]">
            Altitude Unit
        </span>
        <label for="meter" class="flex items-center gap-2 cursor-pointer">
            <input
                type="radio"
                id="meter"
                name="altitude_unit"
                checked="{{ $chartData["unit"] === "meter" }}" />
            <span
                class="text-tc_sm font-bold text-[rgb(var(--base-color-100))]">
                M.
            </span>
        </label>
        <label for="feet" class="flex items-center gap-2 cursor-pointer">
            <input
                type="radio"
                id="feet"
                name="altitude_unit"
                checked="{{ $chartData["unit"] === "feet" }}" />
            <span
                class="text-tc_sm font-bold text-[rgb(var(--base-color-100))]">
                FT.
            </span>
        </label>
    </div>
    <div class="altitude-chart mx-auto">
        <div class="min-w-[800px] laptop-xl:min-w-full mx-auto">
            <canvas id="myChart" wire:ignore></canvas>
        </div>
    </div>
</div>

@push("styles")
<style>
    .altitude-chart-container {
        container-name: altitude-chart;
        container-type: inline-size;
    }

    @container altitude-chart (width < 800px) {
        .altitude-chart {
            width: 100%;
            overflow-x: scroll;
        }
    }
</style>
@endpush
@push("scripts")
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('chartComponent', () => ({
            chart: null,
            loading: false,
            unit: 'meter',

            async loadScripts() {
                const scripts = [
                    '{{ asset("js/chart.min.js") }}',
                    '{{ asset("js/chartjs-plugin-datalabels.min.js") }}',
                ];

                for (const src of scripts) {
                    await new Promise((resolve, reject) => {
                        const script = document.createElement('script');
                        script.src = src;
                        script.onload = resolve;
                        script.onerror = reject;
                        document.head.appendChild(script);
                    });
                }
            },

            async initializeChart() {
                try {
                    this.loading = true;
                    await this.loadScripts();

                    // Ensure Chart.js is loaded
                    while (typeof Chart === 'undefined') {
                        await new Promise((resolve) =>
                            setTimeout(resolve, 100),
                        );
                    }

                    const ctx = document
                        .getElementById('myChart')
                        .getContext('2d');
                    this.createChart(ctx, @json($chartData));
                } catch (error) {
                    console.error('Error initializing chart:', error);
                } finally {
                    this.loading = false;
                }

                Livewire.on('updateChart', (chartData) => {
                    this.updateChartData(chartData);
                });
            },

            createChart(ctx, data) {
                if (this.chart) {
                    this.chart.destroy();
                }

                const baseColor30 = getComputedStyle(document.documentElement).getPropertyValue('--base-color-30');
                const baseColor100 = getComputedStyle(document.documentElement).getPropertyValue('--base-color-100');
                const baseColor50 = getComputedStyle(document.documentElement).getPropertyValue('--base-color-50');
                const borderColor = baseColor30 || '15, 29, 35';
                const labelColor = baseColor50 || '15, 29, 35';
                const textColor = baseColor100 || '15, 29, 35';

                let width, height, gradient;

                function getGradient(ctx, chartArea) {
                    const chartWidth = chartArea.right - chartArea.left;
                    const chartHeight = chartArea.bottom - chartArea.top;
                    if (!gradient || width !== chartWidth || height !== chartHeight) {
                        // Create the gradient because this is either the first render
                        // or the size of the chart has changed
                        width = chartWidth;
                        height = chartHeight;
                        gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                        gradient.addColorStop(0, 'rgba(255, 255, 255, 0)');
                        gradient.addColorStop(0.5, `rgba(${data.bgColor}, 0.1)`);
                        gradient.addColorStop(1, `rgba(${data.bgColor}, 0.25)`);
                    }

                    return gradient;
                }

                this.chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        ...data,
                        datasets: data.datasets.map(dataset => ({
                            ...dataset,
                            backgroundColor: function(context) {
                                const chart = context.chart;
                                const {
                                    ctx,
                                    chartArea
                                } = chart;

                                if (!chartArea) {
                                    // This case happens on initial chart load
                                    return;
                                }
                                return getGradient(ctx, chartArea);
                            },
                            parsing: {
                                yAxisKey: 'y',
                                xAxisKey: 'x',
                            },
                            borderWidth: 3,
                            borderColor: `rgb(${data.bgColor})`,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: `rgb(${data.bgColor})`,
                            pointStyle: 'circle',
                            pointRadius: 6,
                            pointHoverRadius: 8,
                            pointHoverBackgroundColor: '#fff',
                            tension: 0.4,
                            fill: true,
                        })),
                    },
                    plugins: [ChartDataLabels],
                    options: {
                        showAllTooltips: true,
                        responsive: true,
                        maintainAspectRatio: true,
                        layout: {
                            padding: 0
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    align: 'center',
                                    text: "Altitude",
                                    color: `rgb(${textColor})`,
                                    font: {
                                        size: 14
                                    },
                                    padding: 0,
                                },
                                border: {
                                    color: `rgb(${borderColor})`,
                                },
                                grid: {
                                    color: `rgb(${borderColor})`,
                                },
                                ticks: {
                                    color: `rgb(${labelColor})`,
                                    font: {
                                        size: 14
                                    },
                                    beginAtZero: true,
                                    padding: 20,
                                    autoSkip: false,
                                    maxRotation: 0,
                                    minRotation: 0,

                                }
                            },
                            x: {
                                border: {
                                    dash: [6, 6],
                                    color: `rgb(${borderColor})`,
                                },
                                grid: {
                                    color: `rgb(${borderColor})`,
                                },
                                ticks: {
                                    color: `rgb(${labelColor})`,
                                    font: {
                                        size: 14
                                    },
                                    callback: function(val, index) {
                                        const label = this.getLabelForValue(val);
                                        const parts = label.split(' ');
                                        if (parts.length <= 2) {
                                            return label;
                                        }
                                        return [parts[0] + ' ' + parts[1], parts[2]];
                                    },
                                    beginAtZero: true,
                                    padding: 20,
                                    autoSkip: false,
                                    maxRotation: 0,
                                    minRotation: 0
                                }
                            },

                        },
                        plugins: {
                            datalabels: {
                                labels: {
                                    name: {
                                        color: `rgb(${textColor})`,
                                        align: "top",
                                        offset: 28,
                                        font: {
                                            size: 14,
                                            lineHeight: 1.7
                                        },
                                        formatter: function(value, context) {
                                            const data = context.chart.data.datasets[context.datasetIndex].data[context.dataIndex];
                                            return `${data.place}`;
                                        }
                                    },
                                    value: {
                                        color: `rgb(${textColor})`,
                                        align: "top",
                                        offset: 4,
                                        font: {
                                            size: 14,
                                            weight: "bold",
                                            lineHeight: 1.7
                                        },
                                        padding: 4,
                                        formatter: function(value, context) {
                                            const data = context.chart.data.datasets[context.datasetIndex].data[context.dataIndex];
                                            return `${data.y}m `;
                                        }
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: '#0F1D23',
                                titleColor: '#fff',
                                titleFont: {
                                    size: 16,
                                    weight: 'bold',
                                },
                                titleMarginBottom: 16,
                                bodyFont: {
                                    size: 14,
                                },
                                bodyColor: '#fff',
                                padding: 12,
                                cornerRadius: 6,
                                caretSize: 8,
                                displayColors: false,
                            },
                            legend: {
                                display: false
                            },
                        },
                    },
                });
            },

            updateChartData(data) {
                if (this.chart) {
                    this.chart.destroy();
                }
                this.createChart(
                    document.getElementById('myChart').getContext('2d'),
                    data,
                );
            },
        }));
    });
</script>
@endpush