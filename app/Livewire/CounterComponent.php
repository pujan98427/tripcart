<?php

namespace App\Livewire;

use Livewire\Component;

class CounterComponent extends Component
{
    public $name;

    public function mount()
    {
        $this->name = 0;
    }

    public function render()
    {
        return view('livewire.counter-component');
    }

    public function addNum()
    {
        $this->name++;
    }

    public function subNum()
    {
        if($this->name > 0){
            $this->name--;
        }

    }
}
