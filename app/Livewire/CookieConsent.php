<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CookieConsent as CookieConsentModel;

class CookieConsent extends Component
{
    public $consentMessage;
    public $buttonLabel;
    public $privacyPageUrl;
    public $pageName;
    public function mount()
    {
        $cookieConsent = CookieConsentModel::where('agency_id', agency('id'))
            ->with('page')
            ->first();

        if ($cookieConsent) {
            $this->consentMessage = $cookieConsent->consent_message;
            $this->buttonLabel = $cookieConsent->button_label;
            $this->pageName = $cookieConsent->page?->title ?? null;
            $this->privacyPageUrl = $cookieConsent->page?->slug ?? '#';

        }
    }
    public function render()
    {
        return view('livewire.cookie-consent');
    }
}
