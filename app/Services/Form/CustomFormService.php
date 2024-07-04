<?php

declare(strict_types=1);

namespace App\Services\Form;

use App\Models\CustomForm;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CustomFormService
{
    public function store(array $data): JsonResponse
    {
        try {
            DB::beginTransaction();
            $form = CustomForm::create($data + ['agency_id' => userAgency('id')]);
            $form->fields()->createMany($data['form_fields']);
            $form->settings()->create($data['form_settings']);
            DB::commit();
            return ApiResponse::success($data, "Form data saved successfully", Response::HTTP_CREATED);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return ApiResponse::error([], 'An error occurred while saving form data');
        }
    }
}
