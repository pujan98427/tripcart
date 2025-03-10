<?php

namespace App\Http\Resources;

use App\Services\Redis\RedisService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Hash;

class AgencyResourceMin extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            "title" => $this->title,
            'has_custom_domain' => $this->has_custom_domain,
            "full_domain" => $this->useAgencyHomePage($this->resource),
            "custom_domain" => $this->custom_domain,
            "session_id" => $this->sitePassword(),
        ];
    }

    public function sitePassword()
    {
        if($this->site_password){
            $redisService = new RedisService();
            $sitePassword = $redisService->get('site_password_' . $this->site_password);
            if(!$sitePassword){
                $hashedPassword = Hash::make($this->site_password);
                $redisService->set('site_password_' . $this->site_password, $hashedPassword);
            }
            return $sitePassword;
        }
        return null;
    }
}
