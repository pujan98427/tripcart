<?php

namespace App\CacheService;

use App\Models\TripInquiryForm;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;
use App\Services\Form\CustomFormService;
use App\Models\CustomForm;

class TripInquiryFormCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected $redisService;
    protected $formService;
    protected $model = TripInquiryForm::class;

    public function __construct()
    {
        parent::__construct();
        $this->redisService = new RedisService();
        $this->formService = new CustomFormService;
    }

    /**
     * Update the Redis cache for a given form.
     *
     * @param $form
     * @return void
     */
    public function updateCache($formData): void
    {
        $formId   = null;
        $formInfo = [];
        $button_label = "Submit";
        if ($formData) {
            $customFormData = CustomForm::with('fields')->find($formData->custom_form_id);
            $customForm = $this->formService->showClient($formData, null, $customFormData->button_label??'Submit');
            $formId         = $customFormData && $customFormData->fields && count($customFormData->fields) > 0 ? $customFormData->id : null;
            $button_label = $customFormData->button_label ?? "Submit";
            if ($customForm) {
                $formInfo = $customForm;
            }
        }
        $this->redisService->set('trip-inquiry-form', [
            'formInfo' => $formInfo,
            'formId'   => $formId,
            'button_label' => $button_label,
            'selectedInquiryButton' => $formData->selected_inquiry_button ?? null,
            'inquiryButtonLinkNewTab' => $formData->inquiry_button_link_new_tab ?? null,
            'buttonLink' => $formData->button_link ?? null
        ]);
    }

    public function resetCache($form): void {
        $this->redisService->delete('trip-inquiry-form');
    }
}
