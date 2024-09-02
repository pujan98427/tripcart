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

    public $isMaxLimitReached = false;

    public $btnClickCount = 0;

    public $checkAddBtn = false;

    public $checkSubBtn = false;
    
    public $isAddAllowed = true;
    public $isSubAllowed = true;
    public ?int $categoryId = null;

    public bool $isInitialCategory = false;

    public $oldCount=0;

    public function mount(int $categoryId, string $title, bool $isInitialCategory, Collection $tripPrices, $oldCount=0): void
    {
        $this->checkAddBtn = false;
        $this->checkSubBtn = false;
        $this->btnClickCount = 0;
        $this->isMaxLimitReached = false;
        $this->isAddAllowed = true;
        $this->isSubAllowed = true;
        $this->categoryId = $categoryId;
        $this->title = $title;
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


    #[On('update-is-allowed')]
    public function updateIsAllowed($val = true, $type = 'add'): void
    {
        if($type === 'add'){
            $this->isAddAllowed = $val;
        }else{
            $this->isSubAllowed = $val;
        }
    }

    #[On('update-limit-status')]
    public function updateLimitStatus($value)
    {
        $this->isMaxLimitReached = $value;
    }

    #[On('update-is-disabled')]
    public function updateIsDisabled($type = 'add', $value): void
    {
        if($type === 'add'){
            $this->checkAddBtn = $value;
            if(!$value){
                $this->btnClickCount = 0;
            }
        }else{
            $this->checkSubBtn = $value;
            if(!$value){
                $this->btnClickCount = 0;
            }
        }
    }

    public function addNum(): void
    {
        if(!$this->checkAddBtn){
            return;
        }
        if($this->isAddAllowed){
            $this->travellerCount++;
            $this->dispatch('update-traveller-count-component', $this->title);
            $this->dispatch('update-traveller-count', type: 'add', id: $this->categoryId);
        }
    }

    public function subNum(): void
    {
        if(!$this->checkSubBtn){
            return;
        }
        if($this->travellerCount > 0){
            if ($this->isSubAllowed) {
                $this->travellerCount--;
                $this->dispatch('update-traveller-count-component', $this->title, 'sub');
                $this->dispatch('update-traveller-count', type: 'sub', id: $this->categoryId);
            } 
        }
    }

    public function checkBtnDisability($type)
    {
        $this->btnClickCount++;
        if($type == 'sub' && $this->isMaxLimitReached){
            $this->btnClickCount = 1;
        }
        if($this->btnClickCount > 1){
            return;
        }
        if($type == 'add'){
            $this->checkAddBtn = true;
            $this->addNum();
        } else{
            $this->checkSubBtn = true;
            $this->subNum();
        }
    }

    public function render()
    {
        return view('livewire.counter-component');
    }
}
