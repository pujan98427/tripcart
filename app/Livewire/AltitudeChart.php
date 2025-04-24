<?php

namespace App\Livewire;

use Livewire\Component;

class AltitudeChart extends Component
{
    public $chartData;
    public $class;
    public $chartdesc;

    public function mount($altitudeChart=[],$class = '', $chartdesc = '')
    {
        $this->class = $class;
        $this->chartdesc = $chartdesc;
        $themeColor = $altitudeChart['config']['theme_color'] ?? '66, 66, 66';
        // Extract just the numbers from rgba format if present
        if (preg_match('/rgba?\(([^)]+)\)/', $themeColor, $matches)) {
            $themeColor = $matches[1];
        }
        
        // Only use the first three values (remove alpha)
        $themeColorParts = explode(',', $themeColor);
        $themeColor = implode(',', array_slice($themeColorParts, 0, 3));

        $this->chartData = [
            'datasets' => [
                [
                    'label' => 'Altitude',
                    'data' => $altitudeChart['altitudeChart']??[]
                ],
            ],
            'unit' => $altitudeChart['config']['altitude_unit']??'meter',
            'bgColor' => $themeColor,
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
