<?php
namespace App\Livewire;

use Livewire\Component;

class ExtraService extends Component
{
    public $extraServices = [];
    public $currency = '';

    public function mount($extraServices, $currency)
    {
        $this->extraServices = $extraServices;
        $this->currency = $currency;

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
