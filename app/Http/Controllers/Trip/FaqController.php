<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\FaqRequest;
use App\Http\Resources\Tour\TourFaqResource;
use App\Models\Faq;
use App\Models\Trip;
use App\Models\TripFaq;
use App\Response\ApiResponse;
use App\CacheService\TripCacheService;
use App\Http\Resources\Tour\GlobalFaqResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class FaqController extends Controller
{
    protected $tripCacheService;
    public function __construct(TripCacheService $tripCacheService){
        $this->tripCacheService = $tripCacheService;
    }
    public function index(string $slug)
    {
        $trip = Trip::with(['faqs.faqable'])
            ->where('slug', $slug)
            ->filterByUserAgency()
            ->where('initial_factory', false)
            ->first(['id', 'faq_section_title']);

        if (!$trip) {
            return response()->json(['error' => 'Trip not found'], 404);
        }
        $globalFaqs = Faq::userAgency()->globalFaq()->orderBy('order')->get();
        return response()->json([
            'title' => $trip->faq_section_title,
            'faqs'  => TourFaqResource::collection($trip->faqs)->resolve(),
            'globalFaqs' => GlobalFaqResource::collection($globalFaqs)->resolve()
        ]);
    }

    public function store(string $slug, FaqRequest $request): JsonResponse
    {
        $trip = Trip::where('slug', $slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$trip) {
            ApiResponse::error([], 'Tour not found', Response::HTTP_NOT_FOUND);
        }
        try {
            DB::beginTransaction();
            $globalFaqIds = collect($request->faqs)->whereNotNull('id')->pluck('id')->toArray();
            if(count($globalFaqIds)){
                TripFaq::where('trip_id', $trip->id)->where('faqable_type', Faq::class)->whereNotIn('faqable_id', $globalFaqIds)->delete();
            }
            foreach ($request->faqs as $index => $faq) {
                $persistedFaq = Faq::updateOrCreate([
                    'id' => $faq['id']??null,
                    'agency_id' => userAgency('id'),
                ],
                [
                    'title' => $faq['title'],
                    'description' => in_array($faq['description'], [null, '']) ? null : json_encode($faq['description']),                    
                    'type' => $faq['type'],
                    'user_id' => auth()->id(),
                ]);

                TripFaq::updateOrCreate([
                    'trip_id' => $trip->id,
                    'faqable_type' => Faq::class,
                    'faqable_id' => $persistedFaq->id,
                ],[
                    'order' => $index + 1
                ]);
            }

            $trip->fill([
                'faq_section_title' => $request->title,
                'is_published' => $request->has('is_published') ? booleanValToNum($request->is_published) : $trip->is_published,
                'published_on' => $request->has('published_on') && $request->published_on ? $request->published_on : $trip->published_on
            ])->save();
            DB::commit();
            if (!$trip->wasChanged()) {
                app(TripCacheService::class)->updateCache($trip);
            }

            return ApiResponse::created('Created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error(message: 'Unable to save/update trip faqs.', statusCode: 400);
        }
    }

    public function update(FaqRequest $request, TripFaq $faq): JsonResponse
    {
        $faq->update($request->validated());

        return ApiResponse::created('Updated successfully', Response::HTTP_OK);
    }

    public function destroy($slug, $faqId)
    {
        $trip = Trip::with(['faqs' => function($query) use ($faqId) {
            $query->where('faqable_id', $faqId);
        }, 'faqs.faqable'])->filterByUserAgency()->where('slug', $slug)->first();

        if (!$trip) {
            return ApiResponse::error([], 'Trip not found', Response::HTTP_NOT_FOUND);
        }

        $trip->faqs->each(function($faqable) use ($faqId) {
            TripFaq::where('id', $faqable->id)->delete();
            if ($faqable->faqable->type !== 'global-faq') {
                Faq::where('id', $faqId)->delete();
            }
        });

        $this->tripCacheService->resetCache($trip);

        return ApiResponse::noContent();
    }

    public function syncGlobalFaq($slug, $faqId)
    {
        $trip = Trip::with(['faqs' => function($query) use ($faqId) {
            $query->where('faqable_id', $faqId);
        }, 'faqs.faqable'=>function($query) use ($faqId){
            $query->where(['id'=>$faqId, 'type'=>'faq']);
        }])->filterByUserAgency()
        ->where('slug', $slug)
        ->whereHas('faqs.faqable', function($query) use ($faqId){
            $query->where(['id'=>$faqId, 'type'=>'faq']);
        })
        ->first();
        if(!$trip){
            return ApiResponse::error([], 'Trip not found', Response::HTTP_NOT_FOUND);
        }
        $maxOrder = Faq::userAgency()->globalFaq()->max('order');
        $trip->faqs->each(function($faqable, $index) use ($maxOrder) {
            $faqable->faqable->update(['type' => 'global-faq', 'order' => $maxOrder + $index + 1]);
        });
        return ApiResponse::created('FAQ synchronized with the Global FAQ library.', Response::HTTP_OK);
    }

    public function createGlobalFaq(string $slug, FaqRequest $request)
    {
        $trip = Trip::where('slug', $slug)->filterByUserAgency()->first();
        if(!$trip){
            return ApiResponse::error([], 'Trip not found', Response::HTTP_NOT_FOUND);
        }
        $faqable = null;
        if($request->faqs[0]['type'] === 'global-faq'){
            DB::transaction(function () use ($trip, $request, &$faqable) {
                $requestFaq = $request->faqs[0];
                $faq = Faq::create([
                    'agency_id' => userAgency('id'),
                    'title' => $requestFaq['title'],
                    'description' => in_array($requestFaq['description'], [null, '']) ? null : json_encode($requestFaq['description']),                    
                    'type' => $requestFaq['type'],
                    'user_id' => auth()->id(),
                ]);
                $maxOrder = Faq::userAgency()->globalFaq()->max('order');
                $faqable = $trip->faqs()->create([
                    'faqable_id' => $faq->id,
                    'faqable_type' => Faq::class,
                    'order' => $maxOrder + 1
                ]);
            });
        }

        return ApiResponse::success(['id'=>$faqable->faqable_id], 'Global FAQ created successfully.', Response::HTTP_OK);
    }
}
