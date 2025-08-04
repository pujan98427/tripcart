@props(["class" => ""])
<div
    class="altitude-chart-container before:!content-[none]  rounded-lg border border-[rgb(var(--base-color-20))] px-4 pt-5 pb-3  {{$class}}">
    <div class="flex justify-center items-center gap-4">
        <span class="text-tc_sm text-[rgb(var(--base-color-100))]">
            {{ translation('altitude-unit') }}:
        </span>
        <label for="meter" class="flex items-center gap-2 cursor-pointer">
            <input
                type="radio"
                id="meter"
                name="altitude_unit"
                value="meter"
                class="h-5 w-5 cursor-pointer align-middle accent-[rgb(var(--primary-color-100))] radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"
                {{ $chartData["unit"] === "meter" ? 'checked' : '' }} />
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
                value="feet"
                class="h-5 w-5 cursor-pointer align-middle accent-[rgb(var(--primary-color-100))] radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"
                {{ $chartData["unit"] === "feet" ? 'checked' : '' }} />
            <span
                class="text-tc_sm font-bold text-[rgb(var(--base-color-100))]">
                FT.
            </span>
        </label>
    </div>
    <div class="altitude-chart mx-auto relative">
        <div class="loading-spinner absolute inset-0 flex items-center justify-center bg-white/75 z-10" style="display: none;">
            <svg class="mr-3 -ml-1 size-8 animate-spin text-[rgb(var(--primary-color-100))]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
        <div class="w-full overflow-x-auto small-v-scroll">
            <div class="min-h-[500px] altitude-chart-body min-w-[800px] laptop-xl:min-w-full mx-auto">
                <canvas id="altitudeChart" wire:ignore></canvas>
            </div>
        </div>
    </div>
    @if($chartdesc)
    <div class="border-t border-base-20 my-3"></div>
    <p class="text-center text-[rgb(var(--base-color-100))] text-tc_xs italic">{{ $chartdesc }}</p>
    @endif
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
    document.addEventListener('DOMContentLoaded', function() {
        const chartContainer = document.querySelector('.altitude-chart-container');
        const loadingSpinner = document.querySelector('.loading-spinner');
        const chartBody = document.querySelector('.altitude-chart-body');
        const chartData = JSON.parse('{!! json_encode($chartData, JSON_HEX_TAG) !!}');
        if (chartData.datasets[0].data.length > 10) {
            chartBody.style.width = `${chartData.datasets[0].data.length * 80}px`;
        }
        let chart = null;
        let loading = false;
        let unit = '{{ $chartData["unit"] }}';
        let scriptsLoaded = false;

        // Function to update loading state
        function setLoading(isLoading) {
            loading = isLoading;
            loadingSpinner.style.display = isLoading ? 'flex' : 'none';
        }

        // Create intersection observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !scriptsLoaded) {
                    scriptsLoaded = true;
                    setLoading(true);
                    loadChartScripts().then(() => {
                        initializeChart();
                    });
                    // Disconnect observer after loading
                    observer.disconnect();
                }
            });
        }, {
            threshold: 0.1 // 10% of the element visible
        });

        // Start observing the chart container
        observer.observe(chartContainer);

        // Function to load scripts dynamically
        function loadChartScripts() {
            return new Promise((resolve) => {
                // First load Chart.js
                const chartScript = document.createElement('script');
                chartScript.src = "{{ isDevEnv() ? asset('js/chart.min.js') . '?v=' . config('app.app_version') :  secure_asset('js/chart.min.js') . '?v=' . config('app.app_version') }}";
                chartScript.async = true;
                chartScript.onload = () => {
                    // Then load DataLabels plugin after Chart.js is loaded
                    const dataLabelsScript = document.createElement('script');
                    dataLabelsScript.src = "{{ isDevEnv() ? asset('js/chartjs-plugin-datalabels.min.js') . '?v=' . config('app.app_version') :  secure_asset('js/chartjs-plugin-datalabels.min.js') . '?v=' . config('app.app_version') }}";
                    dataLabelsScript.async = true;
                    dataLabelsScript.onload = () => {
                        // Wait a moment to ensure plugins are registered
                        setTimeout(resolve, 100);
                    };
                    document.head.appendChild(dataLabelsScript);
                };
                document.head.appendChild(chartScript);
            });
        }

        async function initializeChart() {
            try {
                setLoading(true);

                // Ensure Chart.js is loaded
                if (typeof Chart === 'undefined') {
                    console.error('Chart.js is not loaded');
                    return;
                }

                // Check if ChartDataLabels is available
                if (typeof Chart.plugins === 'undefined' || !Chart.plugins.getAll().some(p => p.id === 'datalabels')) {
                    console.warn('ChartDataLabels plugin not properly registered');
                }

                const ctx = document
                    .getElementById('altitudeChart')
                    .getContext('2d');
                createChart(ctx, chartData);
            } catch (error) {
                console.error('Error initializing chart:', error);
            } finally {
                setLoading(false);
            }

            // Set up radio button event listeners
            document.querySelectorAll('input[name="altitude_unit"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.checked) {
                        unit = this.value;

                        const fromUnit = unit === 'feet' ? 'meter' : 'feet';

                        if (chart) {
                            // Convert all data points
                            chart.data.datasets.forEach(dataset => {
                                dataset.data.forEach(dataPoint => {
                                    // Store original values if not already stored
                                    if (!dataPoint.original) {
                                        dataPoint.original = {
                                            meter: fromUnit === 'feet' ? dataPoint.y / 3.28084 : dataPoint.y,
                                            feet: fromUnit === 'meter' ? dataPoint.y * 3.28084 : dataPoint.y
                                        };
                                    }
                                    
                                    // Use the stored original values instead of converting back and forth
                                    dataPoint.y = Math.round(dataPoint.original[unit]);
                                });
                            });

                            chart.update();
                        }
                    }
                });
            });
        }

        function createChart(ctx, data) {
            setLoading(true);

            if (chart) {
                chart.destroy();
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

            const annotationLine = {
                id: 'annotationLine',
                afterDatasetsDraw(chart, arg, plugins) {
                    const {
                        ctx,
                        tooltip,
                        data,
                        chartArea: {
                            left,
                            right,
                            top,
                            bottom,
                            width,
                            height
                        },
                        scales: {
                            x,
                            y
                        }
                    } = chart;

                    if (tooltip._active.length > 0) {
                        const xCoor = tooltip._active[0].element.x;
                        const yCoor = tooltip._active[0].element.y;

                        ctx.strokeStyle = 'rgba(0, 0, 0, 1)';
                        ctx.lineWidth = 1;
                        ctx.setLineDash([6, 6]);

                        ctx.beginPath();
                        ctx.moveTo(xCoor, top);
                        ctx.lineTo(xCoor, bottom);
                        ctx.stroke();

                        ctx.setLineDash([]);
                    }
                }
            }

            // Check if ChartDataLabels is defined and use it safely
            const plugins = [];
            if (window.ChartDataLabels) {
                plugins.push(window.ChartDataLabels);
            } else {
                console.warn('ChartDataLabels plugin not found');
            }
            plugins.push(annotationLine);

            chart = new Chart(ctx, {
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
                plugins: plugins,
                options: {
                    showAllTooltips: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            top: 60,
                        }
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
                                    textAlign: "center",
                                    offset: 28,
                                    font: {
                                        size: 14,
                                        lineHeight: 1.3
                                    },
                                    formatter: function(value, context) {
                                        const data = context.chart.data.datasets[context.datasetIndex].data[context.dataIndex];
                                        return data.place.replace(/\s+/g, '\n');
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
                                        const unitSuffix = unit === 'feet' ? 'ft' : 'm';
                                        return `${data.y}${unitSuffix} `;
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
                            bodySpacing: 10,
                            padding: 12,
                            cornerRadius: 6,
                            caretSize: 8,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    const data = context.raw;
                                    const unitSuffix = unit === 'feet' ? 'ft' : 'm';
                                    let lines = [`Altitude: ${data.y}${unitSuffix}`];

                                    // Add distance if available
                                    if (data.distance) {
                                        lines.push(`Distance: ${data.distance}`);
                                    }

                                    // Add duration if available
                                    if (data.duration) {
                                        lines.push(`Duration: ${data.duration}`);
                                    }

                                    return lines;
                                }
                            }
                        },
                        legend: {
                            display: false
                        },
                    },
                },
            });

            setLoading(false);
        }
    });
</script>
@endpush