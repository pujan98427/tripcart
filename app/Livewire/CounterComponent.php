<?php

namespace App\Livewire;

use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Livewire\Attributes\On;

class CounterComponent extends Component
{
    public $title = '';
    public int $travellerCount = 0;

    public ?int $max_pax = null;

    public $isAllowed = true;
    public ?int $categoryId = null;

    public bool $isInitialCategory = false;

    public $oldCount=0;

    public function mount(int $categoryId, string $title, bool $isInitialCategory, Collection $tripPrices, $oldCount=0): void
    {
        // $this->max_pax = null;

        $this->isAllowed = true;
        $this->categoryId = $categoryId;
        $this->title = $title;
        // foreach ($tripPrices as $price) {
        //     if($this->categoryId == $price->trip_price_category_id){
        //         $this->max_pax = $price->max_pax;
        //         break;
        //     }
        // }
        if($isInitialCategory){
            $this->travellerCount++;
            $this->dispatch('update-traveller-count-component', $this->title);
        }
        if ($oldCount && $oldCount > 0) {
            $this->travellerCount = $oldCount;
            if($isInitialCategory){
                for ($i=0; $i < ($oldCount-1); $i++) {
                    $this->dispatch('update-traveller-count-component', $this->title);
                }
            }else{
                for ($i=0; $i < $oldCount; $i++) {
                    $this->dispatch('update-traveller-count-component', $this->title);
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.counter-component');
    }

    #[On('update-is-allowed')]
    public function updateIsAllowed($val = true)
    {
        $this->isAllowed = $val;
    }

    public function addNum(): void
    {
        if($this->isAllowed){
            $this->travellerCount++;
            $this->dispatch('update-traveller-count-component', $this->title);
            $this->dispatch('update-traveller-count', type: 'add', id: $this->categoryId);
        }
    }

    public function subNum(): void
    {
        if($this->travellerCount > 0){
            if ($this->isAllowed) {
                $this->travellerCount--;
                $this->dispatch('update-traveller-count-component', $this->title, 'sub');
                $this->dispatch('update-traveller-count', type: 'sub', id: $this->categoryId);
            } 
        }
    }
}
