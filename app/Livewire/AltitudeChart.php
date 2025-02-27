<?php

namespace App\Livewire;

use Livewire\Component;

class AltitudeChart extends Component
{
    public $chartData;

    public function mount()
    {
        $this->chartData = [
            'labels' =>  [
                ['Day 1', 'Kathmandu'],
                ['Day 1', 'Pokhara'],
                ['Day 2', 'Ulleri'],
                ['Day 3', 'Ghorepani'],
                ['Day 4', 'Tadapani'],
                ['Day 5', 'Chomrong'],
                ['Day 6', 'Doban'],
                ['Day 7', 'Deurali'],
                ['Day 7', 'Kathamdnu'],
            ],
            'datasets' => [
                [
                    'label' => 'Altitude',
                    'data' => [
                        500, 150, 1230, 1945, 2500, 1455, 832, 264, 500,
                    ],
                    'borderWidth' => 3,
                    'borderColor' => '#1D4ED8',
                    'pointBackgroundColor' => '#fff',
                    'pointBorderColor' => '#1D4ED8',
                    'pointStyle' => 'circle',
                    'pointRadius' => 6,
                    'pointHoverRadius' => 8,
                    'tension' => 0.4,
                    'fill' => true,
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
