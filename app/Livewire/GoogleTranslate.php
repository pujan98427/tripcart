<?php

namespace App\Livewire;

use Livewire\Component;

class GoogleTranslate extends Component
{
    public $source;
    public function render()
    {
        return view('livewire.google-translate');
    }
}
