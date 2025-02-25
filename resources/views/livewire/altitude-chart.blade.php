<div x-data="chartComponent()" x-init="initializeChart()">
    <div class="flex justify-center items-center">
        <span class="text-base">Altitude Unit</span>
        <div class="flex items-center justify-between">
            <div>
                <input type="radio" id="meter" name="altitude_unit" />
                <label for="meter">M</label>
            </div>
            <div>
                <input type="radio" id="feet" name="altitude_unit" />
                <label for="feet">FT</label>
            </div>
        </div>
    </div>
    <canvas id="myChart" wire:ignore></canvas>
</div>

@push("scripts")
    <script src="{{ asset("js/chart.min.js") }}" defer></script>
    <script
        src="{{ asset("js/chartjs-plugin-datalabels.min.js") }}"
        defer
    ></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('chartComponent', () => ({
                chart: null,
                loading: false,
                unit: 'meter',

                async initializeChart() {
                    // Ensure Chart.js is loaded
                    while (typeof Chart === 'undefined') {
                        await new Promise((resolve) =>
                            setTimeout(resolve, 100),
                        );
                    }

                    try {
                        this.loading = true;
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

                    this.chart = new Chart(ctx, {
                        type: 'line',
                        data: data,
                        plugins: [ChartDataLabels],
                        options: {
                            responsive: true,
                            plugins: {
                                datalabels: {
                                    color: '#36A2EB',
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
