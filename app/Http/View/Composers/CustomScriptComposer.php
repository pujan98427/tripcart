<?php

namespace App\Http\View\Composers;

use App\Models\Feature;
use Illuminate\View\View;
use App\Services\Redis\Client\RedisService;

class CustomScriptComposer
{
    /**
     * Bind data to the view.
     *
     * @param \Illuminate\View\View $view
     * @return void
     */
    public function compose(View $view)
    {
        $redisService = new RedisService;
        $customHeaders = $redisService->get('custom-script');
        if (!$customHeaders) {
            $customHeaders = Feature::select('custom_scripts_header', 'custom_scripts_body', 'custom_scripts_footer', 'google_scripts')->where(['agency_id' => agency('id'), 'is_custom_script_enabled' => true])->first();
            if (!$customHeaders) {
                $customHeaders = (object) [
                    'custom_scripts_header' => '',
                    'custom_scripts_body' => '',
                    'custom_scripts_footer' => '',
                    'google_scripts' => ''
                ];
            }
            $redisService->set('custom-script', $customHeaders);
        }
        $view->with('customHeaders', $customHeaders ?? []);
    }
}
