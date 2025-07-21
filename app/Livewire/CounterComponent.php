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
    public $min_pax = null;

    public $isMaxLimitReached = false;

    public $btnClickCount = 0;

    public $checkAddBtn = false;

    public $checkSubBtn = false;

    public $isAddAllowed = true;
    public $isSubAllowed = true;
    public ?int $categoryId = null;

    public bool $isInitialCategory = false;

    public $oldCount = 0;
    public $categoryMaxPax = null;
    public $categoryMinPax = null;
    public bool $initialized = false;

    public function mount(int $categoryId, string $title, bool $isInitialCategory, Collection $tripPrices, $oldCount = 0, $counter = 0, $category = null): void
    {
        if ($category and isset($category->tripPrice)) {
            $this->min_pax = $category->tripPrice->min_pax;
            $this->max_pax = $category->tripPrice->max_pax;
        }

        $priceCategory = collect($tripPrices)->where('trip_price_category_id', $categoryId)->first();
        $this->categoryMaxPax = optional($priceCategory)->max_pax;
        $this->categoryMinPax = optional($priceCategory)->min_pax;
        $this->checkAddBtn = false;
        $this->checkSubBtn = false;
        $this->btnClickCount = 0;
        $this->isMaxLimitReached = false;
        $this->isAddAllowed = true;
        $this->isSubAllowed = true;
        $this->categoryId = $categoryId;
        $this->title = $title;

        $counter = $category->counter ?? $this->categoryMinPax;
        for ($i = 0; $i < $counter; $i++) {
            $this->travellerCount++;
            $this->dispatch('update-traveller-count-component', $this->title);
            $this->dispatch('update-traveller-count', type: 'add', id: $this->categoryId);
        }
        if ($oldCount && $oldCount > 0) {
            $this->travellerCount = $oldCount;
            if ($isInitialCategory) {
                for ($i = 0; $i < ($oldCount - 1); $i++) {
                    $this->dispatch('update-traveller-count-component', $this->title);
                }
            } else {
                for ($i = 0; $i < $oldCount; $i++) {
                    $this->dispatch('update-traveller-count-component', $this->title);
                }
            }
        }
    }


    #[On('update-is-allowed')]
    public function updateIsAllowed($val = true, $type = 'add'): void
    {
        if ($type === 'add') {
            $this->isAddAllowed = $val;
        } else {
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
        if ($type === 'add') {
            $this->checkAddBtn = $value;
            if (!$value) {
                $this->btnClickCount = 0;
            }
        } else {
            $this->checkSubBtn = $value;
            if (!$value) {
                $this->btnClickCount = 0;
            }
        }
    }

    public function addNum(): void
    {
        if (!$this->checkAddBtn || !$this->isAddAllowed) {
            $this->dispatch('check-max-pax-reached', hasReached: true);
            return;
        }
        $this->dispatch('check-max-pax-reached', hasReached: false);
        if (!$this->categoryMaxPax || ($this->travellerCount < $this->categoryMaxPax)) {
            $this->travellerCount++;
            $this->dispatch('update-traveller-count-component', $this->title);
            $this->dispatch('update-traveller-count', type: 'add', id: $this->categoryId);
        }
    }

    public function subNum(): void
    {
        $this->dispatch('check-max-pax-reached', hasReached: false);
        if (!$this->checkSubBtn || !$this->isSubAllowed) {
            return;
        }
        if ($this->travellerCount > 0) {
            $this->travellerCount--;
            $this->dispatch('update-traveller-count-component', $this->title, 'sub');
            $this->dispatch('update-traveller-count', type: 'sub', id: $this->categoryId);
        }
    }

    public function checkBtnDisability($type)
    {
        if(!$this->initialized) {
            $this->initialized = true;
            $this->dispatch('initialized-successfully');
        }
        $this->btnClickCount++;
        if ($type == 'sub') {
            $this->btnClickCount = 1;
        }
        if ($this->btnClickCount > 1) {
            return;
        }
        if ($type == 'add') {
            $this->checkAddBtn = true;
            $this->addNum();
        } else {
            $this->checkSubBtn = true;
            $this->subNum();
        }
    }

    public function render()
    {
        return view('livewire.counter-component');
    }
}
