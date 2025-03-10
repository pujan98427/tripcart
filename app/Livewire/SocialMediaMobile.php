<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\Redis\Client\RedisService;
class SocialMediaMobile extends Component
{
    public $slug;
    public $title;

    public function mount($trip)
    {
        $this->slug = $trip['slug'];
        $this->title = $trip['title'];
    }

    public function render()
    {
        $redisService = new RedisService();
        $seo = $redisService->get('seo');

        $tripUrl = url("/$seo->trip/" . $this->slug);

        $socialMedia = [
            'facebook' => "https://www.facebook.com/sharer/sharer.php?u=" . urlencode($tripUrl),
            'twitter' => "https://twitter.com/intent/tweet?url=" . urlencode($tripUrl) . "&text=" . $this->title,
            'pinterest' => "https://pinterest.com/pin/create/button/?url=" . urlencode($tripUrl) . "&description=" . $this->title,
            'linkedin' => "https://www.linkedin.com/sharing/share-offsite/?url=" . urlencode($tripUrl),
            'whatsapp' => "https://wa.me/?text=" . urlencode($this->title . " - " . $tripUrl),
            'reddit' => "https://www.reddit.com/submit?url=" . urlencode($tripUrl) . "&title=" . urlencode($this->title),
            'telegram' => "https://t.me/share/url?url=" . urlencode($tripUrl) . "&text=" . urlencode($this->title),
            'email' => "mailto:?subject=" . urlencode($this->title) . "&body=" . urlencode($tripUrl),
        ];

        return view('livewire.social-media-mobile', [
            'socialMedia' => $socialMedia
        ]);
    }
}
