<?php

declare(strict_types=1);

namespace App\Services\Form;

use App\Enums\IntegrationType;
use App\Http\Resources\Form\CustomFormResource;
use App\Http\Resources\RatingReviewResource;
use App\Models\CustomForm;
use App\Models\Feature;
use App\Models\EmailIntegration;
use App\Models\RatingReview;
use App\Response\ApiResponse;
use App\Services\ReusableBlockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use App\Services\Redis\Agency\RedisService;
use function PHPUnit\Framework\isEmpty;

class CustomFormService
{
    public function index(): JsonResponse
    {
        try {
            $searchKey = request()->has('searchKey') ? request('searchKey') : '';
            $forms     = CustomForm::filterByUserAgency()->when($searchKey, function ($query) use ($searchKey) {
                return $query->where('title', 'like', '%' . $searchKey . '%');
            })->get(['title', 'slug', 'is_active']);
            return ApiResponse::success($forms, "Form data lists.", Response::HTTP_CREATED);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return ApiResponse::error([], 'An error occurred while fetching form data.');
        }
    }

    public function show($slug): JsonResponse
    {
        try {
            $form = CustomForm::where('slug', $slug)->with('fields', 'settings')->filterByUserAgency()->first();
            if (!$form) {
                return ApiResponse::error([], 'Trying to fetch a non-existing form.');
            }
            $mappedData = CustomFormResource::collection([$form])->resolve();
            return ApiResponse::success($mappedData[0], "Form data lists.", Response::HTTP_CREATED);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return ApiResponse::error([], 'An error occurred while fetching form data.',Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function showClient($inquiryForm, $soldOutForm=null, $button_label='Submit')
    {
        try {
            $form = CustomForm::query()
                ->withWhereHas('fields', function ($query) {
                    $query->where('is_active', true);
                })
                ->find($inquiryForm->custom_form_id);
            if ($form) {
                $siteKey          = null;
                $recaptchaVersion = null;
                $feature          = Feature::where('agency_id', $form->agency_id)->first();
                if ($feature && $feature->is_reCaptcha_enabled){
                    $siteKey          = $feature->reCaptcha_site_key ? Crypt::decryptString($feature->reCaptcha_site_key) : null;
                    $recaptchaVersion = $feature->reCaptcha_version ? json_decode($feature->reCaptcha_version)->value : null;
                }
                $formData = view('fields')
                    ->with('renderForFrontend',true)
                    ->with('customFormFields', $form->fields)
                    ->with('siteKey',$siteKey)
                    ->with('recaptchaVersion',$recaptchaVersion)
                    ->with('soldOutForm',$soldOutForm)
                    ->with('button_label',$button_label)
                    ->render();
                return ['siteKey'=>$siteKey, 'recaptchaVersion'=>$recaptchaVersion, 'title'=>$form->title, 'form'=>$formData, 'button_label'=>$inquiryForm->button_label, 'button_label_mobile'=>$inquiryForm->button_label_mobile];
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return ApiResponse::error([], 'An error occurred while fetching form data.',Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(array $data): JsonResponse
    {
        try {
            DB::beginTransaction();
            $form = CustomForm::create($data + ['agency_id' => userAgency('id')]);
            $form->fields()->createMany($data['form_fields']);
            if (isset($data['form_settings']['admin_notification_to_address'])) {
                $adminEmails = explode(',', $data['form_settings']['admin_notification_to_address']);
                $adminEmails = array_map('trim', $adminEmails);
                $data['form_settings']['admin_notification_to_address'] = json_encode($adminEmails);
            }
            $form->settings()->create($data['form_settings']);
            DB::commit();
            return ApiResponse::success($data, "Form data saved successfully.", Response::HTTP_CREATED);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return ApiResponse::error([], 'An error occurred while saving form data.');
        }
    }

    public function update(array $data, $slug): JsonResponse
    {
        try {
            DB::beginTransaction();
            $form = CustomForm::where('slug', $slug)->filterByUserAgency()->first();
            if (!$form) {
                return ApiResponse::error([], 'Trying to update a non-existing form.');
            }
            if(isset($data['form_settings']['admin_notification_to_address'])){
                $adminEmails = explode(',', $data['form_settings']['admin_notification_to_address']);
                $adminEmails = array_map('trim', $adminEmails);
                $data['form_settings']['admin_notification_to_address'] = json_encode($adminEmails);
            }
            $form->update($data);
            $form->fields()->delete();
            $form->fields()->createMany($data['form_fields']);
            $form->settings()->delete();
            $form->settings()->create($data['form_settings']);
            DB::commit();
            $redisService = new RedisService();
            $redisService->delete("trip-inquiry-form");
            $redisService->delete("trip-sold-out-form");
            return ApiResponse::success($data, "Form data saved successfully.", Response::HTTP_CREATED);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());
            return ApiResponse::error([], 'An error occurred while saving form data.');
        }
    }

    public function clone($slug)
    {
        try {
            $form = CustomForm::where('slug', $slug)->with('fields', 'settings')->filterByUserAgency()->first();
            if ($form) {
                $form = $form->toArray();
                unset($form['id']);
                $form['title']  = $form['title'] . ' (Copy)';
                $form['slug']   = $form['slug'] . '-' . rand(1000, 9999);
                $formCreated    = CustomForm::create($form);
                $form['fields'] = array_map(function ($field) {
                    unset($field['id'], $field['custom_form_id'], $field['updated_at'], $field['created_at']);
                    return $field;
                }, $form['fields']);
                $formCreated->fields()->createMany($form['fields']);
                unset($form['settings']['id'], $form['settings']['custom_form_id'], $form['settings']['created_at'], $form['settings']['updated_at']);
                $formCreated->settings()->create($form['settings']);
                $forms = CustomForm::filterByUserAgency()->get(['title', 'slug', 'is_active']);
                return ApiResponse::success($forms, "Form data copied successfully", Response::HTTP_CREATED);
            }
            return ApiResponse::error([], 'Trying to clone a non-existing form.');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return ApiResponse::error([], 'An error occurred while saving form data.');
        }
    }

    public function destroy($slug)
    {
        try {
            $form = CustomForm::where('slug', $slug)->filterByUserAgency()->first();
            if (!$form) {
                return ApiResponse::error([], 'Trying to delete a non-existing form.');
            }
            $form->delete();
            return ApiResponse::success([], "Form deleted successfully.", Response::HTTP_CREATED);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return ApiResponse::error([], 'An error occurred while deleting form.');
        }
    }

    public function selectedDestroy($slugs)
    {
        try {
            CustomForm::whereIn('slug', $slugs)->filterByUserAgency()->delete();
            return ApiResponse::success([], "Forms deleted successfully.", Response::HTTP_CREATED);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return ApiResponse::error([], 'An error occurred while deleting form.');
        }
    }

    public function destroyField($form_slug, $field_slug)
    {
        try {
            $form = CustomForm::where('slug', $form_slug)->filterByUserAgency()->first();
            if (!$form) {
                return ApiResponse::error([], 'Trying to delete a field from a non-existing form.');
            }
            $form->fields()->where('slug', $field_slug)->delete();
            return ApiResponse::success([], "Form field deleted successfully.", Response::HTTP_CREATED);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return ApiResponse::error([], 'An error occurred while deleting form field.');
        }
    }

    public function decodeDescription($description, $agencyId = null, $renderForFrontend = false)
    {
        if (empty($description)) {
            return $description;
        }
        $reusableBlockService = new ReusableBlockService();
        $description = json_decode($description);
        if (!is_object($description) || empty((array)$description)) {
            return $description;
        }

        $blocks              = collect(data_get($description, 'blocks'))->each(function ($block) use ($agencyId, $renderForFrontend, $reusableBlockService) {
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
            if ($block->type === "customerReview") {
                $selectedReviews = $block->data?->customerReviewIds??[];
                if(request()->route()->getName()=="blog-pages.show"){
                    $review = userAgency()->review;
                }else{
                    $review = agency()->review;
                }
                $reviewTypes = [];
                if($review){
                    if ((bool) $review->show_tripadvisor_review && in_array('tripadvisor', $selectedReviews)) {
                        $reviewTypes[] = 'tripadvisor';
                    }
                    if ((bool) $review->show_google_review && in_array('google', $selectedReviews)) {
                        $reviewTypes[] = 'google';
                    }
                    if ((bool) $review->show_trustpilot_review && in_array('trustpilot', $selectedReviews)) {
                        $reviewTypes[] = 'trustpilot';
                    }
                }
                $block->data->html = $this->getCustomerReview($reviewTypes);
            }
            if ($block->type == "reusableBlock") {
                $reusableBlockService->decodeDescription($block);
            }
            return $block;
        });

//        filter out deleted reusable blocks
        $blocks = $blocks->filter(function($block){
            return !($block->type === "reusableBlock" && ($block->data->deleted ?? false));
        })->values();

        $description->blocks = $blocks;

        return $description;
    }

    public function getCustomerReview($selectedReviews=[]){
        $perPage = 10;
        $selectedReview = request()->has('type') ? request('type') : $selectedReviews[0]??'tripadvisor';
        $page = request()->has('page') ? request('page') : 1;
        $reviews = RatingReview::query()
            ->with(['images', 'trips'])
            ->where('disable_review', false)
            ->where(['agency_id' => agency('id'), 'type' => $selectedReview])
            ->orderBy('review_time', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        $nextPage = $reviews->currentPage() + 1;
        $hasMorePages = $reviews->hasMorePages();
        
        // Calculate average rating for the selected review type
        $averageRating = RatingReview::where(['agency_id' => agency('id'), 'type' => $selectedReview])
            ->where('disable_review', false)
            ->avg('rating');
        $averageRating = $averageRating ? round((float) $averageRating, 1) : 0;
        $totalReviews = RatingReview::where(['agency_id' => agency('id'), 'type' => $selectedReview])->count();

        $reviews= [
            'selectedReview' => $selectedReview,
            'data' => RatingReviewResource::collection($reviews)??[],
            'next_page' => $hasMorePages ? $nextPage : null,
            'has_more_pages' => $hasMorePages,
            'average_rating' => $averageRating,
            'total_reviews' => $totalReviews
        ];
        return view("frontend.reviews.customer-review", compact(['selectedReviews', 'reviews']))->render();
    }

    public function loadMoreCustomerReview(){
        $perPage = 10;
        $selectedReview = request()->has('type') ? request('type') : 'tripadvisor';
        $page = request()->has('page') ? request('page') : 1;
        $reviews = RatingReview::query()
            ->with(['images', 'trips'])
            ->where('disable_review', false)
            ->where(['agency_id' => agency('id'), 'type' => $selectedReview])
            ->orderBy('review_time', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        $nextPage = $reviews->currentPage() + 1;
        $hasMorePages = $reviews->hasMorePages();

        return [
            'data' => RatingReviewResource::collection($reviews)??[],
            'next_page' => $hasMorePages ? $nextPage : null,
            'has_more_pages' => $hasMorePages,
            'selectedReview' => $selectedReview,
        ];
    }

    public function customFormFields($idColumn, $idValue, $agencyId = null)
    {
        $customFormFields = CustomForm::query()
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

    public function emailDetail($agencyId)
    {
        $details = [[
            'label'  => 'notifications@ontripcart.com',
            'id' => 'notifications@ontripcart.com',
        ]];
        $emailIntegration = EmailIntegration::query()
            ->select(['id', 'sender_email'])
            ->where('agency_id', userAgency('id'))
            ->where('integration_type', IntegrationType::OTHER)
            ->first();

        if ($emailIntegration) {
            $details[] = ([
                'label'  => $emailIntegration->sender_email,
                'id' => $emailIntegration->sender_email,
            ]);
        }

        return ApiResponse::success($details, "Integration found");
    }

    public function getCustomForms()
    {
        $customForms = CustomForm::query()
            ->select(['id', 'title', 'slug'])
            ->where('agency_id', userAgency('id'))
            ->whereIsActive(true)
            ->latest()
            ->get();

        return ApiResponse::success($customForms, "Custom forms fetched successfully");
    }
}
