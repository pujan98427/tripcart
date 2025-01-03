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
        if ($formData) {
            $customForm = $this->formService->showClient($formData);
            $customFormData = CustomForm::with('fields')->find($formData->custom_form_id);
            $formId         = $customFormData && $customFormData->fields && count($customFormData->fields) > 0 ? $customFormData->id : null;
            if ($customForm) {
                $formInfo = $customForm;
            }
        }
        $this->redisService->set('trip-inquiry-form', [
            'formInfo' => $formInfo,
            'formId'   => $formId
        ]);
    }

    public function resetCache($form): void {
        $this->redisService->delete('trip-inquiry-form');
    }
}
