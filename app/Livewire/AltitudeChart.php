<?php

namespace App\Livewire;

use Livewire\Component;

class AltitudeChart extends Component
{
    public $chartData;

    public function mount($altitudeChart=[])
    {
        $this->chartData = [
            'datasets' => [
                [
                    'label' => 'Altitude',
                    'data' => $altitudeChart['altitudeChart']??[]
                ],
            ],
            'unit' => $altitudeChart['config']['altitude_unit']??'meter',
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
