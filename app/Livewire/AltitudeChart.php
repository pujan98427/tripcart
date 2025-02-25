<?php

namespace App\Livewire;

use Livewire\Component;

class AltitudeChart extends Component
{
    public $chartData;

    public function mount()
    {
        $this->chartData = [
            'labels' => ['June', 'July', 'August', 'September', 'October'],
            'datasets' => [
                [
                    'label' => 'Updated Altitude Data',
                    'data' => [45, 30, 70, 90, 50],
                    'backgroundColor' => 'rgba(255, 99, 132, 0.2)',
                    'borderColor' => 'rgba(255, 99, 132, 1)',
                    'borderWidth' => 1,
                ],
            ],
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
