<?php

namespace App\Livewire;

use Livewire\Component;

class ExtraServiceItem extends Component
{
    public $extra_service_items = [];
    public $item = [];
    public int $quantity = 0;
    public $currency = '';

    public function mount($extra_service_items, $currency)
    {
        $this->extra_service_items = $extra_service_items;
        $this->currency = $currency;

        if ($this->extra_service_items) {
            $defaultItem = $extra_service_items->first();
            $this->item = $defaultItem;
        }
    }

    public function render()
    {
        return view('livewire.extra-service-item');
    }

    public function selectedItems($item)
    {
        $this->item = json_decode($item);
        $this->dispatch('update-extra-service', $this->item, $this->quantity);
    }

    public function updateQuantity()
    {
        isset($this->quantity)?
        $this->dispatch('update-extra-service', $this->item, $this->quantity):$this->dispatch('update-extra-service', $this->item, 0);
    }
}
