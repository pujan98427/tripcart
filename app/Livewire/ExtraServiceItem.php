<?php

namespace App\Livewire;

use App\Models\ExtraServiceItem as ModelsExtraServiceItem;
use App\Services\GalleryService;
use Livewire\Component;

class ExtraServiceItem extends Component
{
    public $extraService;
    public $extra_service_items = [];
    public $item = [];
    public $activeItem;
    public int $quantity = 0;
    public $currency = '';
    public $showFullDescription = false;
    public $oldData = [];
    public $loopIndex = 0;

    public function mount($extraService, $extra_service_items, $currency, $oldData, $loopIndex)
    {
        $this->extraService = $extraService;
        $this->extra_service_items = $extra_service_items;
        $this->currency = $currency;

        if ($this->extra_service_items) {
            $defaultItem = $extra_service_items->first();
            $this->item = $defaultItem;
            $this->activeItem = $defaultItem;
            if ($this->activeItem->defaultImage) {
                $image = optional(optional($this->activeItem->defaultImage)->image)->image;
                $this->activeItem->image = GalleryService::getFullImagePathWithUser($image,$this->activeItem->user_id);
            }else{
                $this->activeItem->image = null;
            }
        }
        if ($oldData && array_key_exists($loopIndex, $oldData['extra']) && $oldData['extra'][$loopIndex]['quantity']) {
            $this->item = ModelsExtraServiceItem::where('slug',$oldData['extra'][$loopIndex]['extra'])->first();
            $this->activeItem = $defaultItem;
            $this->quantity = $oldData['extra'][$loopIndex]['quantity'];
            $this->updateQuantity();
        }else{
            $this->oldData = 0;
        }
    }

    public function render()
    {
        return view('livewire.extra-service-item');
    }

    public function selectedItems($item)
    {
        $this->item = json_decode($item);
        $this->activeItem = ModelsExtraServiceItem::where('id',$this->item->id)->first();
        if ($this->activeItem->defaultImage) {
            $image = optional(optional($this->activeItem->defaultImage)->image)->image;
            $this->activeItem->image = GalleryService::getFullImagePathWithUser($image,$this->activeItem->user_id);
        }else{
            $this->activeItem->image = null;
        }
        $this->dispatch('update-extra-service', $this->item, $this->quantity);
    }

    public function updateQuantity()
    {
        if (gettype($this->item) == 'array') {
            $this->activeItem = ModelsExtraServiceItem::where('id',$this->item['id'])->first();
            if ($this->activeItem->defaultImage) {
                $image = optional(optional($this->activeItem->defaultImage)->image)->image;
                $this->activeItem->image = GalleryService::getFullImagePathWithUser($image,$this->activeItem->user_id);
            }else{
                $this->activeItem->image = null;
            }
        }else{
            $this->activeItem = ModelsExtraServiceItem::where('id',$this->item->id)->first();
            if ($this->activeItem->defaultImage) {
                $image = optional(optional($this->activeItem->defaultImage)->image)->image;
                $this->activeItem->image = GalleryService::getFullImagePathWithUser($image,$this->activeItem->user_id);
            }else{
                $this->activeItem->image = null;
            }
        }
        isset($this->quantity)?
        $this->dispatch('update-extra-service', $this->item, $this->quantity):$this->dispatch('update-extra-service', $this->item, 0);
    }

    public function showHideDescription()
    {
        if (gettype($this->item) == 'array') {
            $this->activeItem = ModelsExtraServiceItem::where('id',$this->item['id'])->first();
            if ($this->activeItem->defaultImage) {
                $image = optional(optional($this->activeItem->defaultImage)->image)->image;
                $this->activeItem->image = GalleryService::getFullImagePathWithUser($image,$this->activeItem->user_id);
            }else{
                $this->activeItem->image = null;
            }
        }else{
            $this->activeItem = ModelsExtraServiceItem::where('id',$this->item->id)->first();
            if ($this->activeItem->defaultImage) {
                $image = optional(optional($this->activeItem->defaultImage)->image)->image;
                $this->activeItem->image = GalleryService::getFullImagePathWithUser($image,$this->activeItem->user_id);
            }else{
                $this->activeItem->image = null;
            }
        }
        $this->showFullDescription = !$this->showFullDescription;
    }
}
