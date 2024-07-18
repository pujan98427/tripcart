<?php

namespace App\Http\View\Composers;

use App\Models\Feature;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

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
        if ($agency = agency()) {
            $customHeaders = Cache::remember('customHeaders_' . $agency->id, 60 * 60 * 24, function () use ($agency) {
                return Feature::select('custom_scripts_header', 'custom_scripts_body', 'custom_scripts_footer')->where(['agency_id' => $agency->id, 'is_custom_script_enabled' => true])->first() ?? "";
            });
        }
        // Share the data with the view
        $view->with('customHeaders', $customHeaders ?? []);
    }
}
