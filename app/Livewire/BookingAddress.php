<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Client\ClientUserAddress;

class BookingAddress extends Component
{
    public $address = [
        'company_name'    => '',
        'billing_name'    => '',
        'billing_address' => '',
        'city'            => '',
        'state'           => '',
        'country'         => '',
        'zip'             => '',
        'tax_vat_no'      => '',
    ];

    protected $rules = [
        'address.company_name'    => 'required|string|max:255',
        'address.billing_name'    => 'required|string|max:255',
        'address.billing_address' => 'required|string|max:255',
        'address.city'            => 'required|string|max:255',
        'address.state'           => 'required|string|max:255',
        'address.country'         => 'required|string|max:255',
        'address.zip'             => 'required|string|max:20',
        'address.tax_vat_no'      => 'nullable|string|max:50',
    ];

    public function submit()
    {
        $this->validate();

        try {
            ClientUserAddress::updateOrCreate(
                ['id' => $this->address['id']??null],
                [
                    'company_name'    => $this->address['company_name'],
                    'billing_name'    => $this->address['billing_name'],
                    'billing_address' => $this->address['billing_address'],
                    'city'            => $this->address['city'],
                    'state'           => $this->address['state'],
                    'country'         => $this->address['country'],
                    'zip_postal'      => $this->address['zip'],
                    'tax_vat_no'      => $this->address['tax_vat_no'],
                    'client_user_id'  => auth()->id(),
                ]
            );

            $this->dispatch('showMessage', 'Address saved successfully.');
        } catch (\Exception $e) {
            $this->dispatch('showError', 'An error occurred while saving the address.');
        }
    }


    public function render()
    {
        if (empty($this->address['id'])) {
            $this->address = auth()->user()->clientUserAddress?->toArray()??[];
        }
        return view('livewire.booking-address');
    }
}
