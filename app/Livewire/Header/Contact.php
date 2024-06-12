<?php

namespace App\Livewire\Header;

use Livewire\Component;

class Contact extends Component
{
    public $contact_email;
    public $contact_phone;
    public $mobile_button=false;

    public function mount($contact_email, $contact_phone, $mobile_button=false)
    {
        $this->contact_email = $contact_email;
        $this->contact_phone = $contact_phone;
        $this->mobile_button = $mobile_button;
    }
    public function render()
    {
        return view('livewire.header.contact');
    }
}
