<?php

namespace App\Http\View\Composers;

use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use App\Models\Translation;

class TranslationComposer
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
            $agencyTranslations = Cache::remember('agencyTranslations_' . $agency->id, 60 * 60 * 24, function () use ($agency) {
                return $agency->translations->pluck('translated_value','translation.keywords')->toArray()? : [];
            });
        }
        //check if agencyTranslation is empty array or not
        if (empty($agencyTranslations)) {
            $agencyTranslations = Translation::pluck('spanish','keywords')->toArray();
        }

        // Share the data with the view
        $view->with('translations', $agencyTranslations ?? []);
    }
}
