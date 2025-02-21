<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CookieConsent as CookieConsentModel;
use App\Models\Feature;

class CookieConsent extends Component
{
    public $consentMessage=null;
    public $buttonLabel=null;
    public $privacyPageUrl=null;
    public $pageName=null;
    public function mount()
    {
        $cookieConsent = CookieConsentModel::where('agency_id', agency('id'))
            ->with('page')
            ->first();

        $feature = Feature::filterByAgency()
            ->where('is_cookie_consent_enabled', true)
            ->first();
        if ($cookieConsent && $feature) {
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
