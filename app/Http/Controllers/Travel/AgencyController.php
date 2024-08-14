<?php

namespace App\Http\Controllers\Travel;

use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Travel\AgencyStoreRequest;
use App\Http\Resources\InquiryFormResource;
use App\Jobs\ProcessTripPriceCategoryJob;
use App\Models\Agency;
use App\Models\BlogPage;
use App\Models\CustomForm;
use App\Models\Seo;
use App\Models\TravelCategory;
use App\Notifications\CustomDomainRequestMail;
use App\Services\CloudFlare;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cache;
use App\Models\TripHighlight;
use App\Models\TripInquiryForm;
use App\Services\InitialResourceCreatorService;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

use function PHPUnit\Framework\isEmpty;

class AgencyController extends Controller
{
    public function store(AgencyStoreRequest $request): JsonResponse
    {
        //        $category = TravelCategory::where('slug', $request->category)->first();
        //
        //        if (!$category) {
        //            return ApiResponse::error([], 'Category not found');
        //        }

        //        $domain = Str::slug($request->title);
        //        $domainConfigured = true;
        //        $loopCount = 1;

        //        while ($domainConfigured) {
        //            $domainCount = Agency::where('domain', $domain)->count();
        //            if ($domainCount === 0) {
        //                $domainConfigured = false;
        //            } else {
        //                $domain .= '-' . $loopCount;
        //                $loopCount++;
        //            }
        //        }

        $authUser = auth()->user();
        try {
            DB::beginTransaction();
            if (!blank($request->agency_id)) {
                $agency = Agency::find($request->agency_id);
            } else {
                $agency = new Agency();
            }
            $agency->user_id = $authUser->id;
            $agency->title = $request->name;
            $agency->domain = $request->subdomain;
            $agency->currency = '$';
            $agency->save();

            // add agencyId to user
            $authUser->agency_id = $agency->id;
            $authUser->save();            

            // Adding default price categories
            if ($authUser->user_type === UserType::TRAVELADMIN->value) {
                ProcessTripPriceCategoryJob::dispatch($authUser->id, $agency->id);
            }
            DB::commit();

            return ApiResponse::created('Agency created successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return ApiResponse::error([], $e->getMessage());
        }
        return ApiResponse::noContent();
    }


    public function storeWebsiteInfo(Request $request)
    {
        $request->validate([
            "stage" => "nullable|string",
            "customDomain" => ["url", "nullable", "string", Rule::unique('agencies', 'custom_domain')->ignore(userAgency()->id)],
            "tourType" => "nullable|string",
            "categories" => "required|array",
            "bookingNumber" => "nullable|string",
            "otherCategory" => "nullable|string",
        ], [
            'customDomain.url' => 'Website link should be a valid domain (https://example.com).',
            'customDomain.unique' => 'This domain is already taken.',
            'categories.required' => 'At least one industry is required.'
        ]);

        /*
         * Get Agency Instance
         */
        $agency = userAgency();

        /*
         * Save Website Info
         */
        $websiteInfo = [
            "stage" => $request->stage,
            "tourType" => $request->tourType,
            "categories" => $request->categories,
            "bookingNumber" => $request->bookingNumber,
            "customDomain" => $request->customDomain,
            "otherCategory" => $request->otherCategory,
        ];
        $agency->website_info = json_encode($websiteInfo);
        $agency->save();
        $cache_key = clientDomainKey();
        Cache::forget("agency_" . $cache_key);
        return ApiResponse::created('Website info saved successfully');
    }
    public function storeAgencyAddress(Request $request)
    {
        $request->validate([
            "address" => "nullable|string",
            "city" => "nullable|string",
            "state" => "nullable|string",
            "zip" => "nullable|string",
            "country" => "required",
            "timezone_id" => "nullable|integer"
        ]);

        $agency = userAgency();

        $agency->address1 = $request->streetAddress;
        $agency->city = $request->city;
        $agency->state = $request->state;
        $agency->zipcode = $request->zipCode;
        $agency->country_id = $request->country;
        $agency->is_configured = true;
        $agency->save();
      
        /**
         * Save User's timezone
         */
        if ($request->timezone_id) {
            $user = auth()->user();
            $user->timezone_id = $request->timezone_id;
            $user->save();
        }
        
        $authUser = auth()->user();
        if ($agency) {
            InitialResourceCreatorService::initialResourceCreate($authUser, $agency);
        }

        $cache_key = clientDomainKey();
        Cache::forget("agency_" . $cache_key);
        return ApiResponse::created('Agency address saved successfully');
    }

    public function createTermsConditionPage($agency)
    {
        BlogPage::create([
            "title" => "Terms & conditions",
            "slug" => "terms-conditions",
            "status" => true,
            "published" => true,
            "description" => "",
            "agency_id" => $agency->id,
            "user_id" => auth()->id(),
            "author_id" => auth()->id(),
            "published_on" => now()
        ]);
    }


    public function getCurrencyList()
    {
        return $this->getCurrenciesOrCheckSymbol('list');
    }

    public function saveCurrency(Request $request)
    {
        $validated = $request->validate([
            'currency' => 'string|min:1|max:7|nullable',
        ]);

        $isSymbolFromTheCurrencyList = $this->getCurrenciesOrCheckSymbol('booleanValue', $request->symbol);

        if (!$validated || $isSymbolFromTheCurrencyList) {
            return ApiResponse::error([], "Currency Not Detected");
        }

        $agency = userAgency();

        if (!$agency) {
            return ApiResponse::error([], "User Not Found");
        }

        $agency->currency = $request->currency;
        $agency->save();

        $cache_key = "agency_" . authUserDomainKey();
        if (Cache::has($cache_key)) {
            Cache::forget($cache_key);
        }
        return ApiResponse::success([], "Saved Successfully");
    }

    public function getSavedCurrency()
    {
        $agency = userAgency();

        if (!$agency) {
            return ApiResponse::error([], "User Not Found");
        }

        return ApiResponse::success(['currency' => $agency->currency], 'Fetched Successfully');
    }

    public function getDomain()
    {
        $agency = userAgency();
        return ApiResponse::success([
            'subdomain' => $agency->domain,
            'has_custom_domain' => boolval($agency->has_custom_domain),
            'custom_domain' => $agency->custom_domain,
            'nameserver_1' => $agency->cloudflare_nameserver_1,
            'nameserver_2' => $agency->cloudflare_nameserver_2,
        ], 'Domain information fetched');
    }

    public function updateDomain(Request $request)
    {
        if (RateLimiter::tooManyAttempts(throttleKey('domain-update'), 5)) {
            return ApiResponse::error([], 'Too many requests, please try again later.', Response::HTTP_TOO_MANY_REQUESTS);
        }
        try {
            $agency = userAgency();

            $this->validate($request, [
                'subdomain' => [
                    'required',
                    Rule::unique('agencies', 'domain')->ignore($agency->id),
                ],
                'custom_domain' => [
                    'nullable',
                    'url',
                    Rule::unique('agencies', 'custom_domain')->ignore($agency->id),
                    'not_regex:/\b(?:https?:\/\/)?(?:www\.)?[^.\s]*\.(codewingproducts\.com|tripcart\.com|tripcart\.site)(?:\/[^\s]*)?\b/',
                ],
            ]);

            /**
             * Update domain
             */
            $agency->update([
                'domain' => $request->subdomain ? $request->subdomain : $agency->domain,
                'has_custom_domain' => $request->custom_domain && $request->custom_domain !== null ? true : false,
                'custom_domain' => $request->custom_domain ? $request->custom_domain : null
            ]);

            /**
             * Notify admin if custom domain is requested
             */
            if ($request->custom_domain && ($request->custom_domain !== $agency->custom_domain)) {
                Notification::route('mail', config('mail.admin_email'))
                    ->notify(
                        new CustomDomainRequestMail(
                            $request->custom_domain
                        )
                    );
            }

            /*
             * Add DNS record to Cloudflare
             */
            if (!blank($request->custom_domain) && config('travel-sass.server_ip')) {
                $cloudFlare = new CloudFlare();
                $cloudFlareResponse = $cloudFlare->addDnsRecord($request->custom_domain, config('travel-sass.server_ip'), 'A');

                /*
                 * Get zone id and nameservers from Cloudflare
                 * and save to agency
                 */
                $zone = $cloudFlareResponse['zone'];
                if (isset($zone->id)) {
                    $agency->cloudflare_zone_id = $zone->id;
                    $agency->cloudflare_nameserver_1 = $zone->name_servers[0];
                    $agency->cloudflare_nameserver_2 = $zone->name_servers[1];
                    $agency->save();
                }
            }

            /**
             * Clear cache
             */
            Cache::forget($agency->domain . '__default_navigation');
            Cache::forget($agency->domain . '__default_of_many_menu');
            /**
             * Throttle the request only if successful
             */
            RateLimiter::hit(throttleKey('domain-update'), 60);
            return ApiResponse::created('Updated successfully');
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }    

    function checkConnection(Request $request)
    {
        if ($socket = @fsockopen($request->url, 80, $errno, $errstr, 30)) {
            fclose($socket);
            return ApiResponse::noContent('204');
        } else {
            return ApiResponse::noContent('418');
        }
    }

    public function getCurrenciesOrCheckSymbol($type, $symbol = '')
    {
        $path = public_path('js/currencies.json');
        $currencies = \File::get($path);
        $jsonDecodedCurrencies = json_decode($currencies, true);

        if ($type === 'list' && $symbol === '') {
            //            To fetch list of currencies
            return $jsonDecodedCurrencies;
        } else {
            //            To verify the symbol is from the list of the currencies array
            $_currencies = array_values($jsonDecodedCurrencies);
            $symbols = [];
            foreach ($_currencies as $curr) {
                array_push($symbols, $curr['symbol']);
            }
            return in_array($symbol, $symbols);
        }
    }

    public function getTripHighlight()
    {
        /*
         * Auth user & Agency
         */
        $authUser = auth()->user();
        $agency = userAgency();

        /*
         * Trip highlight
         */
        $highlight = TripHighlight::where('agency_id', $agency->id)->first();
        return ApiResponse::successObject($highlight, 'Tour highlight fetched successfully');
    }

    public function getInquiryForm()
    {
        $inquiryForm = TripInquiryForm::with("CustomForm")->where('agency_id', userAgency('id'))->first();
        $inquiryForm = $inquiryForm ? InquiryFormResource::collection([$inquiryForm])->resolve()[0] : null;
        $customForms = CustomForm::select('title', 'slug')->where(['agency_id' => userAgency('id'), 'is_active' => true])->get();
        return ApiResponse::successObject(['inquiryForm' => $inquiryForm, 'customForms' => $customForms], 'Tour inquiry form fetched successfully');
    }

    public function storeTripHighlight(Request $request): JsonResponse
    {
        // $request->validate([
        //     'description' => 'required'
        // ]);
        try {
            /*
             * Auth user Agency
             */
            $agency = userAgency();

            $highlight = TripHighlight::where('agency_id', $agency->id)->first();
            if (!$highlight) {
                $highlight = new TripHighlight();
            }
            $highlight->agency_id = $agency->id;
            $highlight->description = $request->description;
            $highlight->save();

            $agency_slug = slug($agency->title);
            if ($request->has('inquiryForm') && !empty($request->inquiryForm) && $customForm = CustomForm::where(['agency_id' => $agency->id, 'slug' => $request->inquiryForm['slug']])->first()) {
                $inquiryForm = TripInquiryForm::updateOrCreate(
                    ['agency_id' => $agency->id],
                    ['custom_form_id' => $customForm->id, 'button_label' => $request->button_label ?? 'Ask a Question']
                );
                $inquiry_form_cache_name = "trip_inquiry_form_$agency_slug";
                if ($inquiryForm) {
                    Cache::put($inquiry_form_cache_name, $inquiryForm);
                } else {
                    Cache::forget($inquiry_form_cache_name);
                }
            } else {
                $inquiryForm = TripInquiryForm::where('agency_id', $agency->id)->first();
                if ($inquiryForm) {
                    $inquiryForm->delete();
                    Cache::forget("trip_inquiry_form_$agency_slug");
                }
            }
            /*
             * Cache the trip highlight
             */
            $activity_cache_name = "trip_highlight_$agency_slug";
            Cache::put($activity_cache_name, $highlight);

            return ApiResponse::successObject($highlight, 'Tour highlight saved successfully');
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }
}
