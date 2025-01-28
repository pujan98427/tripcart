<?php

namespace App\CacheService;

use App\Models\TripSoldOutForm;
use App\Services\Redis\Agency\RedisService;
use App\Traits\ValidatesClassName;
use App\Services\Form\CustomFormService;
use App\Models\CustomForm;

class TripSoldOutFormCacheService extends BaseCacheService
{
    use ValidatesClassName;
    protected $redisService;
    protected $formService;
    protected $model = TripSoldOutForm::class;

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
            $customForm = $this->formService->showClient($formData,'SoldOut');
            $customFormData = CustomForm::with('fields')->find($formData->custom_form_id);
            $formId         = $customFormData && $customFormData->fields && count($customFormData->fields) > 0 ? 'SoldOut'.$customFormData->id : null;
            if ($customForm) {
                $formInfo = $customForm;
            }
        }
        $this->redisService->set('trip-sold-out-form', [
            'formInfo' => $formInfo,
            'formId'   => $formId
        ]);
    }

    public function resetCache($form): void {
        $this->redisService->delete('trip-sold-out-form');
    }
}
