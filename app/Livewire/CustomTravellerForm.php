<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class CustomTravellerForm extends Component
{
    public $travellerCount = 0;
    public $formData;
    public array $travellers = [];

    public function mount($formData = null)
    {
        $this->formData = $formData;
        // Initialize with the traveller count from formData
        $this->travellerCount = $formData['traveller_count'] ?? 0;
    }

    #[On('update-total-traveller')]
    public function updateTravellerCount($count)
    {
        $this->travellerCount = $count;
        $this->dispatch('traveller-count-updated', count: $this->travellerCount);
    }

    #[On('update-traveller-specified-count')]
    public function updateTravellerSpecifiedCount($category, string $action = 'add'): void
    {
        if ($action === 'add') {
            array_push($this->travellers, $category);
        }

        if ($action === 'sub') {
            if (in_array($category, $this->travellers)) {
                $categoryFirstIndex = array_search($category, $this->travellers);
                unset($this->travellers[$categoryFirstIndex]);
                $this->travellers = array_values($this->travellers);
            }
        }

        asort($this->travellers);
        $this->travellerCount = count($this->travellers);
        $this->dispatch('traveller-count-updated', count: $this->travellerCount);
    }

    public function render()
    {
        return view('livewire.custom-traveller-form', [
            'travellerCount' => $this->travellerCount,
            'formData' => $this->formData
        ]);
    }
}