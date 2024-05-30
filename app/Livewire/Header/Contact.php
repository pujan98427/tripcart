<?php

namespace App\Livewire\Header;

use Livewire\Component;

class Contact extends Component
{
    public $contact_email;
    public $contact_phone;

    public function mount($contact_email, $contact_phone)
    {
        $this->contact_email = $contact_email;
        $this->contact_phone = $contact_phone;
    }
    public function render()
    {
        return view('livewire.header.contact');
    }
}
