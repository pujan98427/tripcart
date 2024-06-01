<?php

namespace App\Livewire;

use Livewire\Component;

class ScrollToTop extends Component
{
    public $showScrollTop = false;

    protected $listeners = ['checkScrollPosition'];

    public function checkScrollPosition($scrollY)
    {
        $this->showScrollTop = $scrollY > 300;
    }

    public function scrollToTop()
    {
        $this->emit('scrollToTop');
    }

    public function render()
    {
        return view('livewire.scroll-to-top');
    }
}
