<?php

namespace App\Livewire;

use Livewire\Component;

class CounterComponent extends Component
{
    public $title = '';
    public int $travellerCount = 0;

    public ?int $categoryId = null;

    public bool $isInitialCategory = false;

    public function mount(int $categoryId, string $title, bool $isInitialCategory): void
    {
        $this->categoryId = $categoryId;
        $this->title = $title;
        if($isInitialCategory){
            $this->travellerCount++;
            $this->dispatch('update-traveller-count-component', $this->title);
        }
    }

    public function render()
    {
        return view('livewire.counter-component');
    }

    public function addNum(): void
    {
        $this->travellerCount++;
        $this->dispatch('update-traveller-count-component', $this->title);
        $this->dispatch('update-traveller-count', type: 'add', id: $this->categoryId);
    }

    public function subNum(): void
    {
        if ($this->travellerCount > 0) {
            $this->travellerCount--;
            $this->dispatch('update-traveller-count-component', $this->title, 'sub');
            $this->dispatch('update-traveller-count', type: 'sub', id: $this->categoryId);
        }
    }
}
