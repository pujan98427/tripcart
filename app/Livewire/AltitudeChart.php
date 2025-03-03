<?php

namespace App\Livewire;

use Livewire\Component;

class AltitudeChart extends Component
{
    public $chartData;

    public function mount()
    {
        $this->chartData = [
            'datasets' => [
                [
                    'label' => 'Altitude',
                    'data' => [
                        [
                            'x' => 'Day 1 Kathmandu',
                            'y' => 500,
                            'place' => 'Kathmandu',
                            'duration' => '5 - 6 hours',
                            'distance' => '6.5km / 4.04 miles',
                        ],
                        [
                            'x' => 'Day 1 Pokhara',
                            'y' => 150,
                            'place' => 'Pokhara',
                            'duration' => '5 - 6 hours',
                            'distance' => '6.5km / 4.04 miles',
                        ],
                        [
                            'x' => 'Day 2',
                            'y' => 1230,
                            'place' => 'Ulleri',
                            'duration' => '5 - 6 hours',
                            'distance' => '6.5km / 4.04 miles',
                        ],
                        [
                            'x' => 'Day 3',
                            'y' => 1945,
                            'place' => 'Ghorepani',
                            'duration' => '5 - 6 hours',
                            'distance' => '6.5km / 4.04 miles',
                        ],
                        [
                            'x' => 'Day 4',
                            'y' => 2500,
                            'place' => 'Tadapani',
                            'duration' => '5 - 6 hours',
                            'distance' => '6.5km / 4.04 miles',
                        ],
                        [
                            'x' => 'Day 5',
                            'y' => 1455,
                            'place' => 'Chomrong',
                            'duration' => '5 - 6 hours',
                            'distance' => '6.5km / 4.04 miles',
                        ],
                        [
                            'x' => 'Day 6',
                            'y' => 832,
                            'place' => 'Doban',
                            'duration' => '5 - 6 hours',
                            'distance' => '6.5km / 4.04 miles',
                        ],
                        [
                            'x' => 'Day 7',
                            'y' => 264,
                            'place' => 'Deurali',
                            'duration' => '5 - 6 hours',
                            'distance' => '6.5km / 4.04 miles',
                        ],
                    ],
                ],
            ],
            'unit' => 'meter',
            'bgColor' => '29, 78, 216',
        ];
    }

    public function updatedChartData()
    {
        $this->dispatch('updateChart', $this->chartData);
    }

    public function render()
    {
        return view('livewire.altitude-chart');
    }
}
