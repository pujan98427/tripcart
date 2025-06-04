<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class DynamicTravellerDetail extends Component
{
    public $primary_category;
    public $group_travellers = [];
    public $errors;
    public $oldData = [];
    public $currentyear;
    public $formData=[];
    public array $travellers = [];
    public $nationalities = [];
    public $isLoading = true;

    public function mount($formData, $nationalities, $primary_category, $errors, $oldData)
    {
        $this->formData = $formData;
        $this->nationalities = $nationalities;
        $this->primary_category = $primary_category;
        $this->errors = $errors;
        $this->oldData = $oldData;
        $this->currentyear = date('Y');
        $this->isLoading = true;

        if (authClientUser()) {
            $clientUser = authClientUser();
            $this->setLeadEmail($clientUser->email);
            [$this->oldData['person'][0]['firstName'], $this->oldData['person'][0]['lastName']] = $this->splitName($clientUser->name);
            $this->oldData['person'][0]['email'] = $clientUser->email;
            $this->oldData['person'][0]['phone'] = $clientUser->phone;
            
            if (isset($clientUser->bookingTraveller) && isset($clientUser->bookingTraveller->dob)) {
                [$this->oldData['person'][0]['dob_day'], $this->oldData['person'][0]['dob_month'], $this->oldData['person'][0]['dob_year']] = $this->splitDOB($clientUser->bookingTraveller->dob->format('Y-m-d'));
            }
            
            if (isset($clientUser->bookingTraveller) && isset($clientUser->bookingTraveller->nationality)) {
                $this->oldData['person'][0]['nationality'] = $clientUser->bookingTraveller->nationality;
            }
            
            if (isset($clientUser->bookingTraveller) && isset($clientUser->bookingTraveller->honorific)) {
                $this->oldData['person'][0]['honorific'] = $clientUser->bookingTraveller->honorific;
            }
        }
    }

    public function splitName($fullName)
    {
        $name = explode(' ', $fullName);
        $firstName = $name[0];
        $lastName = '';
        if (count($name) > 1) {
            $lastName = $name[1];
        }
        return [
            $firstName,
            $lastName
        ];
    }

    public function splitDOB($dob)
    {
        if (!$dob) {
            return [
                '',
                '',
                ''
            ];
        }
        $dob = explode('-', $dob);
        $dob_day = $dob[2];
        $dob_month = $dob[1];
        $dob_year = $dob[0];
        return [
            $dob_day,
            $dob_month,
            $dob_year
        ];
    }

    public function render()
    {
        return view('livewire.dynamic-traveller-detail');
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
        $this->isLoading = false;
    }

    public function setLeadEmail($email)
    {
        $this->dispatch('set-lead-email', $email);
    }
}
