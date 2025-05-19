<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CustomForm;
use App\Models\Feature;
use App\Models\ReusableBlock;
use Illuminate\Support\Facades\Crypt;

class ReusableBlockService
{
    public function decodeDescription($description, $agencyId = null, $renderForFrontend = false)
    {
        if (empty($description)) {
            return $description;
        }

        $description = json_decode($description);
        if (!is_object($description) || empty((array)$description)) {
            return $description;
        }

        $blocks              = collect(data_get($description, 'blocks'))->each(function ($block) use ($agencyId, $renderForFrontend) {
            if ($block->type === "customForm") {
                $customFormId = $block->data?->customFormId;
                $customFormFields = $this->customFormFields("id", $customFormId, $agencyId);
                $customForm = CustomForm::select('button_label')->find($customFormId);
                $button_label = 'Submit';
                if($customForm){
                    $button_label = $customForm->button_label;
                }
                $siteKey          = null;
                $recaptchaVersion = null;
                if ($renderForFrontend) {
                    $feature          = Feature::where('agency_id', $agencyId)->first();
                    if ($feature && $feature->reCaptcha_version){
                        $siteKey          = $feature->is_reCaptcha_enabled ? Crypt::decryptString($feature->reCaptcha_site_key) : null;
                        $recaptchaVersion = $feature->is_reCaptcha_enabled ? json_decode($feature->reCaptcha_version)->value : null;
                    }
                }
                $block->data->html = view("fields", compact('customFormFields', 'renderForFrontend', 'siteKey', 'recaptchaVersion', 'button_label'))->render();
            }
            return $block;
        });
        $description->blocks = $blocks;

        return $description;
    }

    public function customFormFields($idColumn, $idValue, $agencyId = null)
    {
        $customFormFields = ReusableBlock::query()
            ->join('custom_form_fields as cff', 'custom_forms.id', '=', 'cff.custom_form_id')
            ->select("cff.id","custom_forms.id as custom_form_id", "cff.label", "cff.type", "cff.slug", "cff.options", "cff.placeholder", "cff.description", "cff.is_required")
            ->where('agency_id', $agencyId ?? userAgency('id'))
            ->where('cff.is_active', true)
            ->where('custom_forms.' . $idColumn, $idValue)
            ->get();

        $customFormFields->map(function ($field) {
            $field->options = $field->options ? json_decode($field->options) : [];
            return $field;
        });

        return $customFormFields;
    }
}
