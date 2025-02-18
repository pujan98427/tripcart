<?php

namespace App\Livewire;

use Livewire\Component;

class SocialMediaMobile extends Component
{
    public $trip;

    public function mount($trip)
    {
        $this->trip = $trip;
    }

    public function render()
    {
        $tripUrl = url("/trips/" . $this->trip['slug']);
        $title = urlencode($this->trip['title'] ?? 'Check out this trip');

        $socialMedia = [
            'facebook' => "https://www.facebook.com/sharer/sharer.php?u=" . urlencode($tripUrl),
            'twitter' => "https://twitter.com/intent/tweet?url=" . urlencode($tripUrl) . "&text=" . $title,
            'pinterest' => "https://pinterest.com/pin/create/button/?url=" . urlencode($tripUrl) . "&description=" . $title,
            'linkedin' => "https://www.linkedin.com/sharing/share-offsite/?url=" . urlencode($tripUrl),
            'whatsapp' => "https://wa.me/?text=" . urlencode($title . " - " . $tripUrl),
            'reddit' => "https://www.reddit.com/submit?url=" . urlencode($tripUrl) . "&title=" . urlencode($title),
            'telegram' => "https://t.me/share/url?url=" . urlencode($tripUrl) . "&text=" . urlencode($title),
            'email' => "mailto:?subject=" . urlencode($title) . "&body=" . urlencode($tripUrl),
        ];

        return view('livewire.social-media-mobile', [
            'socialMedia' => $socialMedia
        ]);
    }
}
