<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use App\Models\Translation;
use App\Services\Redis\Client\RedisService;

class TranslationComposer
{
    protected $redisService;

    public function __construct()
    {
        $this->redisService = new RedisService();
    }
    /**
     * Bind data to the view.
     *
     * @param \Illuminate\View\View $view
     * @return void
     */
    public function compose(View $view)
    {
        \Log::info('TranslationComposer');
        $agencyTranslations = $this->redisService->get('translations');
        if (empty($agencyTranslations)) {
            $agencyTranslations = [];
            if ($agency = agency()) {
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
                $agencyTranslations = Translation::pluck('english','slug')->toArray();
            }
            $this->redisService->set('translations', $agencyTranslations);
            $agencyTranslations = $this->redisService->get('translations');
        }
        // Share the data with the view
        $view->with('translations', $agencyTranslations ?? []);
    }
}
