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
    public $type; 
    public $data;
    public $pageType;

    public function mount($data)
    {
        $this->data = $data;
        $feature = Feature::filterByAgency()->first();
        if ($feature) {
            $this->is_social_sharing_enabled = $feature->is_social_sharing_enabled ? true : false;
        }else{
            $this->is_social_sharing_enabled = true;
        }

        $this->socialSharing = SocialSharing::where('agency_id', agency('id'))
        ->where('enabled', true)
        ->orderBy('order')
        ->get();

        $this->pageType = isset($data['pageType']) ? $data['pageType'] : 'trip';
        $this->type = isset($data['type']) ? $data['type'] : 'trip';
        $this->slug = isset($data['slug']) ? $data['slug'] : '';
        $this->title = isset($data['title']) ? $data['title'] : '';
        
    }

    public function render()
    {
        $redisService = new RedisService();
        $seo = $redisService->get('seo');
        $baseUrl = url("/");
        $url = match($this->type) {
            'post' => "$baseUrl/{$seo->post}/{$this->slug}",
            default => "$baseUrl/{$seo->trip}/{$this->slug}"
        };

        $socialUrls = [
            'facebook' => "https://www.facebook.com/sharer/sharer.php?u=" . urlencode($url),
            'twitter' => "https://twitter.com/intent/tweet?url=" . urlencode($url) . "&text=" . $this->title,
            'pinterest' => "https://pinterest.com/pin/create/button/?url=" . urlencode($url) . "&description=" . $this->title,
            'linkedin' => "https://www.linkedin.com/sharing/share-offsite/?url=" . urlencode($url),
            'whatsapp' => "https://wa.me/?text=" . urlencode($this->title . " - " . $url),
            'reddit' => "https://www.reddit.com/submit?url=" . urlencode($url) . "&title=" . urlencode($this->title),
            'telegram' => "https://t.me/share/url?url=" . urlencode($url) . "&text=" . urlencode($this->title),
            'email' => "mailto:?subject=" . urlencode($this->title) . "&body=" . urlencode($url),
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
            'socialMedia' => !empty($orderedSocialMedia) ? $orderedSocialMedia : $socialUrls,
            'pageType' => $this->pageType
        ]);
    }
}
