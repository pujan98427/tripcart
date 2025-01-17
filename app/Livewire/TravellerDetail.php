<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class TravellerDetail extends Component
{
    public $_nationalities;
    public $primary_category;
    public $show_category = false;
    public $group_travellers = [];
    public $errors;
    public $oldData = [];
    public $currentyear;

    public array $travellers = [];

    public function mount($primary_category, $_nationalities, $show_category, $errors, $oldData)
    {
        $this->_nationalities = $_nationalities;
        $this->primary_category = $primary_category;
        $this->show_category = $show_category;
        $this->errors = $errors;
        $this->oldData = $oldData;
        $this->currentyear = date('Y');
    }

    public function render()
    {
        return view('livewire.traveller-detail');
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
    }

    public function setLeadEmail($email)
    {
        $this->dispatch('set-lead-email', $email);
    }
}
