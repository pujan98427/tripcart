<?php
namespace App\Livewire;

use Livewire\Component;

class ExtraService extends Component
{
    public $extraServices = [];
    public $currency = '';
    public $oldData = [];

    public function mount($extraServices, $currency, $oldData)
    {
        $this->extraServices = $extraServices;
        $this->currency = $currency;
        $this->oldData = $oldData;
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
