<div>
    <div class="mb-4 flex items-center justify-between">
        <div class="flex gap-2">
            <x-secondary-button wire:click="setPeriod('week')" :class="$period === 'week' ? 'bg-gray-200 dark:bg-gray-700' : ''">
                週間
            </x-secondary-button>
            <x-secondary-button wire:click="setPeriod('month')" :class="$period === 'month' ? 'bg-gray-200 dark:bg-gray-700' : ''">
                月間
            </x-secondary-button>
        </div>
    </div>

    <div wire:ignore class="h-full w-full">
        <canvas id="healthChart"></canvas>
    </div>

    @script
        <script>
            let chart = null;

            function initChart() {
                const ctx = document.getElementById('healthChart');
                const data = @json($chartData);

                if (chart) {
                    chart.destroy();
                }

                chart = new Chart(ctx, {
                    type: 'line',
                    data: data,
                    options: {
                        responsive: true,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        scales: {
                            'y-weight': {
                                type: 'linear',
                                display: true,
                                position: 'left',
                                title: {
                                    display: true,
                                    text: '体重 (kg)'
                                }
                            },
                            'y-steps': {
                                type: 'linear',
                                display: true,
                                position: 'right',
                                title: {
                                    display: true,
                                    text: '歩数'
                                },
                                grid: {
                                    drawOnChartArea: false,
                                },
                            },
                            'y-calories': {
                                type: 'linear',
                                display: true,
                                position: 'right',
                                title: {
                                    display: true,
                                    text: 'カロリー (kcal)'
                                },
                                grid: {
                                    drawOnChartArea: false,
                                },
                            },
                        }
                    }
                });
            }

            // 初期化
            initChart();

            // データ更新時に再描画
            $wire.on('chartDataUpdated', () => {
                initChart();
            });
        </script>
    @endscript
</div>
