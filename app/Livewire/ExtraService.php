<?php
namespace App\Livewire;

use Livewire\Component;

class ExtraService extends Component
{
    public $extraServices = [];

    public function mount($extraServices)
    {
        $this->extraServices = $extraServices;

        $defaultExtraService = $extraServices->first();

        if ($defaultExtraService) {
            $defaultItem = $defaultExtraService->extra_service_items->first();
            $this->item = $defaultItem;
        }
    }

    public function render()
    {
        return view('livewire.extra-service');
    }
}
