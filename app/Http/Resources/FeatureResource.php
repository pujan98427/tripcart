<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;

class FeatureResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $redirections = [];

        foreach ($this->redirections as $redirect) {
            $redirections[] = [
                'from' => $redirect->from,
                'to' => $redirect->to,
                'type' => json_decode($redirect->type),
            ];
        }
        return [
            'is_feature_enabled' => [
                'redirection'   => $this->is_redirection_enabled ?? false,
                'custom_script' => $this->is_custom_script_enabled ?? false,
                'custom_css'    => $this->is_custom_css_enabled ?? false,
                'reCaptcha'     => $this->is_reCaptcha_enabled ?? false,
                'group_size'    => $this->is_group_size_enabled ?? false,
                'cookie_consent' => $this->is_cookie_consent_enabled ?? false,
                'altitude_chart' => $this->is_altitude_chart_enabled ?? false,
                'itinerary_info' => $this->is_itinerary_info_enabled ?? false,
                'notice_bar' => $this->is_notice_bar_enabled ?? false,
                'google_translate' => $this->is_google_translate_enabled ?? false,
                'white_label' => $this->is_white_label_enabled ?? false,
                'social_sharing' => $this->is_social_sharing_enabled ?? true,
                'reusable_blocks' => $this->is_reusable_blocks_enabled ?? false,
                'jquery' => $this->is_jquery_enabled ?? false,
                'custom_checkout' => $this->custom_checkout ?? false,
                'travel_insurance' => $this->is_travel_insurance_enabled ?? false,
            ],
            'redirection' => $redirections ?? null,
            'custom_script' => [
                'header' => json_decode($this->custom_scripts_header) ?? null,
                'body' => json_decode($this->custom_scripts_body) ?? null,
                'footer' => json_decode($this->custom_scripts_footer) ?? null,
                'google_scripts' => json_decode($this->google_scripts) ?? null,
            ],
            'custom_css' => [
                'css' => json_decode($this->custom_css) ?? null,
            ],
            'reCaptcha' => [
                'site_key' => $this->reCaptcha_site_key ? Crypt::decryptString($this->reCaptcha_site_key) : null,
                'secret_key' => $this->reCaptcha_secret_key ? Crypt::decryptString($this->reCaptcha_secret_key) : null,
                'version' => json_decode($this->reCaptcha_version) ?? null,
                'callback' => json_decode($this->reCaptcha_callback) ?? null,
            ],
        ];
    }
}
