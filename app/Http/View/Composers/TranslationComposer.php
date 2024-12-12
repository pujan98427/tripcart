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
        $agencyTranslations = [];
        if ($agency = agency()) {
            if (Cache::has('agencyTranslations_' . $agency->id)) {
                $agencyTranslations = Cache::get('agencyTranslations_' . agency()->id);
            }else{
                $translations = Translation::with(['agencyTranslations' => function ($query) use ($agency) {
                    $query->where(['agency_id' => $agency->id, 'language_id' => $agency->language_id]);
                }])->get();
                $agencyTranslations = $translations->mapWithKeys(function ($translation) {
                    // Check if agencyTranslations exists and has a translated_value
                    $translatedValue = optional($translation->agencyTranslations->first())->translated_value;
                    // Use translated_value if present, otherwise fallback to the keyword
                    return [$translation->keywords => $translatedValue ?? $translation->keywords];
                })->toArray();
                //store the above data in cache
                Cache::put('agencyTranslations_' . $agency->id, $agencyTranslations, now()->addDay());
            }
        }
        //check if agencyTranslation is empty array or not
        if (empty($agencyTranslations)) {
            $agencyTranslations = Translation::pluck('english','keywords')->toArray();
        }
        // Share the data with the view
        $view->with('translations', $agencyTranslations ?? []);
    }
}
