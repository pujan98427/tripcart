<?php

namespace App\Services;

use App\Models\Translation;

class TranslationService
{
    public function loadRelations($agency=null)
    {
        $agency = $agency ?? userAgency();
        $agencyTranslations = [];
        if ($agency) {
            $translations = Translation::with(['agencyTranslations' => function ($query) use ($agency) {
                $query->where(['agency_id' => $agency->id, 'language_id' => $agency->language_id]);
            }])->get();
            $agencyTranslations = $translations->mapWithKeys(function ($translation) {
                // Check if agencyTranslations exists and has a translated_value
                $translatedValue = optional($translation->agencyTranslations->first())->translated_value;
                // Use translated_value if present, otherwise fallback to the keyword
                return [strtolower($translation->slug) => $translatedValue ?? $translation->keywords];
            })->toArray();
        }
        //check if agencyTranslation is empty array or not
        if (empty($agencyTranslations)) {
            $agencyTranslations = Translation::pluck('english', 'slug')->toArray();
        }
        return $agencyTranslations;
    }
}
