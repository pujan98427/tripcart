<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class ClientAccountDetail extends Component
{

    public $first_name = '';
    public $last_name = '';
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    // Validation rules
    protected $rules = [
        'first_name' => 'required|string|max:100',
        'last_name' => 'required|string|max:100',
        'current_password' => 'required|string',
        'new_password' => 'required|string|min:8|confirmed',
        'new_password_confirmation' => 'required|string|min:8',
    ];

    // Mount method to populate initial data if needed
    public function mount()
    {
        if (Auth::guard('client')->check()) {
            $this->first_name = authClientUser('first_name');
            $this->last_name = authClientUser('last_name');
        }
    }

    // Dynamic validation rules
    protected function rules()
    {
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
        ];
        if ($this->current_password || $this->new_password || $this->new_password_confirmation) {
            $rules['current_password'] = 'required|string';
            $rules['new_password'] = 'required|string|min:8|confirmed';
            $rules['new_password_confirmation'] = 'required|string|min:8';
        }
        return $rules;
    }

    // Update user details and handle password change
    public function updateDetails()
    {
        if (Auth::guard('client')->check()) {
            $this->validate();
            $user = Auth::guard('client')->user();
            $user->name = "$this->first_name $this->last_name";

            // Handle password change
            if ($this->current_password || $this->new_password || $this->new_password_confirmation) {
                if (!Hash::check($this->current_password, $user->password)) {
                    $this->dispatch('showError', 'The current password you entered is incorrect.');
                    return;
                }
                $user->password = Hash::make($this->new_password);
            }

            $user->save();
            $this->dispatch('showMessage', 'Your details have been successfully updated.');
            return;
        }
        $this->dispatch('showError', 'You are not authorized to make these changes.');
    }


    public function render()
    {
        return view('livewire.client-account-detail');
    }
}
