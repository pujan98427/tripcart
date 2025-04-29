<?php

namespace App\Livewire;

use Livewire\Component;

class CustomTravellerForm extends Component
{
    public $formData;
    public $formValues = [];
    public $countries = [];

    public function mount($formData = null)
    {
        $this->formData = $formData ?? [
            'lead_travelers' => [
                'type' => 'lead_traveller',
                'form_fields' => []
            ],
            'additional_travelers' => null
        ];

        $this->countries = [
            ['id' => 1, 'name' => 'Afghanistan'],
            ['id' => 2, 'name' => 'Aland Islands'],
            ['id' => 3, 'name' => 'Albania'],
            ['id' => 4, 'name' => 'Algeria'],
            ['id' => 5, 'name' => 'American Samoa'],
            ['id' => 6, 'name' => 'Andorra'],
            ['id' => 7, 'name' => 'Angola'],
            ['id' => 8, 'name' => 'Anguilla'],
            ['id' => 9, 'name' => 'Antarctica'],
            ['id' => 10, 'name' => 'Antigua And Barbuda'],
            ['id' => 11, 'name' => 'Argentina'],
            ['id' => 12, 'name' => 'Armenia'],
            ['id' => 13, 'name' => 'Aruba'],
            ['id' => 14, 'name' => 'Australia'],
            ['id' => 15, 'name' => 'Austria'],
            ['id' => 16, 'name' => 'Azerbaijan'],
            ['id' => 17, 'name' => 'Bahamas The'],
            ['id' => 18, 'name' => 'Bahrain'],
            ['id' => 19, 'name' => 'Bangladesh'],
            ['id' => 20, 'name' => 'Barbados']
        ];

        $this->initializeFormValues();
    }

    protected function initializeFormValues()
    {
        if (isset($this->formData['lead_travelers']['form_fields'])) {
            foreach ($this->formData['lead_travelers']['form_fields'] as $row) {
                foreach ($row['columns'] as $column) {
                    foreach ($column['fields'] as $field) {
                        $this->formValues[$field['id']] = '';
                    }
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.custom-traveller-form');
    }
}
