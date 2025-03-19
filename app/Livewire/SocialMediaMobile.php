<?php

namespace App\Livewire;

use App\Models\Feature;
use App\Models\SocialSharing;
use Livewire\Component;
use App\Services\Redis\Client\RedisService;
class SocialMediaMobile extends Component
{
    public $slug;
    public $title;
    public $socialSharing;
    public $is_social_sharing_enabled;

    public function mount($trip)
    {
       
        $feature = Feature::filterByAgency()
            ->where('is_social_sharing_enabled', true)
            ->first();

        $this->is_social_sharing_enabled = $feature ? true : false;

        $this->socialSharing = SocialSharing::where('agency_id', agency('id'))
        ->where('enabled', true)
        ->orderBy('order')
        ->get();
        
        $this->slug = $trip['slug'];
        $this->title = $trip['title'];
        
    }

    public function render()
    {
        $redisService = new RedisService();
        $seo = $redisService->get('seo');
        $tripUrl = url("/$seo->trip/" . $this->slug);

        $socialUrls = [
            'facebook' => "https://www.facebook.com/sharer/sharer.php?u=" . urlencode($tripUrl),
            'twitter' => "https://twitter.com/intent/tweet?url=" . urlencode($tripUrl) . "&text=" . $this->title,
            'pinterest' => "https://pinterest.com/pin/create/button/?url=" . urlencode($tripUrl) . "&description=" . $this->title,
            'linkedin' => "https://www.linkedin.com/sharing/share-offsite/?url=" . urlencode($tripUrl),
            'whatsapp' => "https://wa.me/?text=" . urlencode($this->title . " - " . $tripUrl),
            'reddit' => "https://www.reddit.com/submit?url=" . urlencode($tripUrl) . "&title=" . urlencode($this->title),
            'telegram' => "https://t.me/share/url?url=" . urlencode($tripUrl) . "&text=" . urlencode($this->title),
            'email' => "mailto:?subject=" . urlencode($this->title) . "&body=" . urlencode($tripUrl),
        ];
        $orderedSocialMedia = [];
        if ($this->socialSharing) {
            foreach ($this->socialSharing as $platform) {
                $platformName = strtolower($platform->name);
                if (isset($socialUrls[$platformName])) {
                    $orderedSocialMedia[$platformName] = $socialUrls[$platformName];
                }
            }
        }

        return view('livewire.social-media-mobile', [
            'socialMedia' => !empty($orderedSocialMedia) ? $orderedSocialMedia : $socialUrls
        ]);
    }
}
