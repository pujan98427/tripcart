<?php

namespace App\Http\Controllers\Travel;

use App\Enums\ContactNumberType;
use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Http\Requests\MiscellaneousRequest;
use App\Http\Requests\Travel\AgencyStoreRequest;
use App\Http\Resources\CurrencyResource;
use App\Http\Resources\InquiryFormResource;
use App\Jobs\CheckDomainStatus;
use App\Jobs\ResizeGalleryImageJob;
use App\Models\Agency;
use App\Models\AgencyValue;
use App\Models\ContactNumber;
use App\Models\Currency;
use App\Models\CustomForm;
use App\Models\TripHighlight;
use App\Models\TripInquiryForm;
use App\Models\TripPriceCategory;
use App\Models\TripSoldOutForm;
use App\Models\UserAgency;
use App\Models\Gallery;
use App\Models\Galleryable;
use App\Models\Seo;
use App\Models\SeoPageType;
use App\Notifications\CustomDomainRequestMail;
use App\Response\ApiResponse;
use App\Services\Booking\BookingService;
use App\Services\BrevoService;
use App\Services\CloudFlare;
use App\Services\GalleryService;
use App\Services\InitialResourceCreatorService;
use App\Services\Redis\Agency\RedisService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class AgencyController extends Controller
{
    public function store(AgencyStoreRequest $request): JsonResponse
    {
        $authUser = auth()->user();
        try {
            DB::beginTransaction();
            if (!blank($request->agency_id)) {
                $agency = Agency::find($request->agency_id);
            } else {
                $agency = new Agency();
            }
            /**
             * Setting super admin for agency
             */
            $agency->user_id = $authUser->id;

            $agency->title         = $request->name;
            $agency->domain        = $request->subdomain;
            $agency->currency      = 'USD $';
            $agency->site_password = Str::random(6);
            $agency->save();

            /**
             * Assign agency to user
             */
            $authUser->agency_id = $agency->id;
            $authUser->save();

            $userAgency = UserAgency::firstOrNew([
                'user_id'   => $authUser->id,
                'agency_id' => $agency->id,
            ]);

            if (!$userAgency->exists) {
                $userAgency->save();
            }

            // Adding default price categories
            if ($authUser->user_type === UserType::TRAVELADMIN->value) {
                $categories = ['Adult', 'Child'];
                foreach ($categories as $category) {
                    TripPriceCategory::updateOrCreate(['agency_id' => $agency->id, 'slug' => strtolower($category)], [
                        'user_id'             => $authUser->id,
                        'label'               => $category,
                        'is_default'          => $category === 'Adult',
                        'is_system_populated' => 1,
                        'status'              => $category === 'Adult' ? 1 : 0,
                    ]);
                }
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
            "stage"         => "required|string",
            "customDomain"  => [
                "url",
                "nullable",
                "string",
                Rule::unique('agencies', 'custom_domain')->ignore(userAgency()->id)
            ],
            "tourType"      => "required|string",
            "categories"    => "required|array",
            "bookingNumber" => "required|string",
            "otherCategory" => "nullable|string",
        ], [
            'customDomain.url'    => 'Website link should be a valid domain (https://example.com).',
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
        $websiteInfo          = [
            "stage"         => $request->stage,
            "tourType"      => $request->tourType,
            "categories"    => $request->categories,
            "bookingNumber" => $request->bookingNumber,
            "customDomain"  => $request->customDomain,
            "otherCategory" => $request->otherCategory,
        ];
        $agency->website_info = json_encode($websiteInfo);
        $agency->save();
        return ApiResponse::created('Website info saved successfully');
    }

    public function storeAgencyAddress(Request $request)
    {
        $request->validate([
            "streetAddress" => "required|string",
            "city"          => "required|string",
            "state"         => "required|string",
            "zipCode"       => "required|string",
            "phone_code_id" => "required|integer",
            "phone_number"  => "required|string",
            "country"       => "required",
            "timezone_id"   => "nullable|integer"
        ], [
            'phone_code_id.required' => 'Phone code is required.'
        ]);

        $agency = userAgency();

        $agency->address1      = $request->streetAddress;
        $agency->city          = $request->city;
        $agency->state         = $request->state;
        $agency->zipcode       = $request->zipCode;
        $agency->country_id    = $request->country;
        $agency->phone_code_id = $request->phone_code_id;
        $agency->phone_number  = $request->phone_number;
        $agency->is_configured = true;
        $agency->save();

        /**
         * Save User's timezone
         */
        if ($request->timezone_id) {
            $user              = auth()->user();
            $user->timezone_id = $request->timezone_id;
            $user->save();
        }

        $authUser = auth()->user();
        if ($agency) {
            InitialResourceCreatorService::initialResourceCreate($authUser, $agency);
        }
        return ApiResponse::created('Agency address saved successfully');
    }

    public function getCurrencyList()
    {
        $currencies = Currency::all();
        return CurrencyResource::collection($currencies);
    }

    public function saveCurrency(Request $request)
    {
        $validated = $request->validate([
            'currency' => 'required|string|min:1|max:7',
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

        // Updating the currency code in cache
        BookingService::getCodeBasedOnSymbol($request->currency);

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
            'subdomain'         => $agency->domain,
            'has_custom_domain' => boolval($agency->has_custom_domain),
            'custom_domain'     => $agency->custom_domain ? preg_replace(
                '/^https?:\/\//',
                '',
                $agency->custom_domain
            ) : null,
            'nameserver_1'      => $agency->cloudflare_nameserver_1,
            'nameserver_2'      => $agency->cloudflare_nameserver_2,
        ], 'Domain information fetched');
        if ($agency->has_custom_domain && !$agency->setup_widget_complete) {
           $brevo = new BrevoService(intval(config('travel-sass.trip_cart_user_list_id')));
           $brevo->updateWebsiteCustomized(userAgency()->user->email);
        }
    }

    public function updateDomain(Request $request)
    {
        if (RateLimiter::tooManyAttempts(throttleKey('domain-update'), 5)) {
            return ApiResponse::error(
                [],
                'Too many requests, please try again later.',
                Response::HTTP_TOO_MANY_REQUESTS
            );
        }
        try {
            $agency = userAgency();

            if ($request->custom_domain && !preg_match('/^https?:\/\//', $request->custom_domain)) {
                $request->merge(['custom_domain' => 'https://' . $request->input('custom_domain')]);
            }

            if ($request->custom_domain && preg_match('/\/$/', $request->custom_domain)) {
                $request->merge(['custom_domain' => rtrim($request->input('custom_domain'), "/")]);
            }
            $this->validate($request, [
                'subdomain'     => [
                    'required',
                    Rule::unique('agencies', 'domain')->ignore($agency->id),
                ],
                'custom_domain' => [
                    'nullable',
                    Rule::unique('agencies', 'custom_domain')->ignore($agency->id),
                    'not_regex:/\b(?:https?:\/\/)?(?:www\.)?[^.\s]*\.(codewingproducts\.com|tripcart\.com|tripcart\.site)(?:\/[^\s]*)?\b/',
                ],
            ]);
            /**
             * Notify admin if custom domain is requested
             */
            if ($request->custom_domain && ($request->custom_domain !== $agency->custom_domain)) {
                CheckDomainStatus::dispatch($agency, $request->custom_domain)->delay(now()->addMinutes(30));
                Notification::route('mail', config('mail.admin_email'))
                    ->notify(
                        new CustomDomainRequestMail(
                            $request->custom_domain
                        )
                    );
            }
            /**
             * Update domain
             */
            $agency->update([
                'domain'            => $request->subdomain ? $request->subdomain : $agency->domain,
                'has_custom_domain' => $request->custom_domain && $request->custom_domain !== null ? true : false,
                'custom_domain'     => $request->custom_domain ? $request->custom_domain : null
            ]);
            /**
             * Add DNS record to Cloudflare
             */
            if (!blank($request->custom_domain)) {
                $zoneId = config('travel-sass.zone_id');

                $cloudFlare         = new CloudFlare();
                $cloudFlareResponse = $cloudFlare->addCustomHostname($request->custom_domain, $zoneId);
                /*
                    * Get zone id and nameservers from Cloudflare
                    * and save to agency
                    */

                if (isset($cloudFlareResponse)) {
                    for ($i = 0; $i < 2; $i++) {
                        if (isset($cloudFlareResponse[$i]['data']['result']->id)) {
                            if ($i == 0) {
                                $agency->cloudflare_nameserver_1 = $cloudFlareResponse[$i]['data']['result']->id;
                            } else {
                                $agency->cloudflare_nameserver_2 = $cloudFlareResponse[$i]['data']['result']->id;
                            }
                        }
                    }
                    $agency->save();
                }
            } else {
                /**
                 * Reset fields if custom domain is not provided
                 * Remove custom hostname from cloudflare
                 */
                if (!blank($agency->cloudflare_zone_id)) {
                    $zoneId             = config('travel-sass.zone_id');
                    $cloudFlare         = new CloudFlare();
                    $cloudFlareResponse = $cloudFlare->removeCustomHostname($zoneId, $agency->cloudflare_zone_id);
                }

                $agency->cloudflare_zone_id = null;
                $agency->save();
            }
            /**
             * Throttle the request only if successful
             */
            RateLimiter::hit(throttleKey('domain-update'), 60);
            Artisan::call('app:generate-agency-sitemap', ['agency_id' => $agency->id]);
            return ApiResponse::created('Domain updated successfully');
        } catch (Exception $e) {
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
        $path                  = public_path('js/currencies.json');
        $currencies            = \File::get($path);
        $jsonDecodedCurrencies = json_decode($currencies, true);

        if ($type === 'list' && $symbol === '') {
            //            To fetch list of currencies
            return $jsonDecodedCurrencies;
        } else {
            //            To verify the symbol is from the list of the currencies array
            $_currencies = array_values($jsonDecodedCurrencies);
            $symbols     = [];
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
        $agency   = userAgency();

        /*
         * Trip highlight
         */
        $highlight = TripHighlight::where('agency_id', $agency->id)->first();
        return ApiResponse::successObject($highlight, 'Tour highlight fetched successfully');
    }

    /*
    * Get form data for trip inquiry and sold out form
    */
    public function getFormData()
    {
        $inquiryForm = $this->getForm(TripInquiryForm::class);
        $soldOutForm = $this->getForm(TripSoldOutForm::class);
        $customForms = CustomForm::select('title', 'slug')->where(['agency_id' => userAgency('id'), 'is_active' => true])->get();
        $agencyValues = AgencyValue::where('agency_id', userAgency('id'))->get();
        $itineraryToggle = $agencyValues->where('key', 'itinerary_toggle')->first()->value ?? 0;
        $roundOffDiscount = $agencyValues->where('key', 'round_off_discount')->first()->value ?? 1;
        $bookingButtonLabel = $agencyValues->where('key', 'booking_button_label')->first()->value ?? 'Choose Your Date';
        $whatsAppInfo = ContactNumber::where('agency_id', userAgency('id'))->where(
            'type',
            ContactNumberType::WHATSAPP->value
        )->first();
        if ($whatsAppInfo) {
            $whatsAppInfo->photo = $whatsAppInfo->galleryable?->image;
            if ($whatsAppInfo->photo) {
                $whatsAppInfo->photoId = $whatsAppInfo->photo->id;
                $whatsAppInfo->photo->path = GalleryService::getFullStorageImagePath($whatsAppInfo->galleryable?->image?->full_path);
            }
        }


        return ApiResponse::successObject([
            'inquiryForm'      => $inquiryForm,
            'soldOutForm'      => $soldOutForm,
            'customForms'      => $customForms,
            'roundOffDiscount' => $roundOffDiscount,
            'itineraryToggle'  => $itineraryToggle,
            'whatsAppInfo'     => $whatsAppInfo,
            'bookingButtonLabel' => $bookingButtonLabel,
        ], 'Form data fetched successfully');
    }

    public function getCustomizationData()
    {
        $agencyValues      = AgencyValue::where('agency_id', userAgency('id'))->get();
        $tripGalleryLayout = $agencyValues->where(
            'key',
            'trip_gallery_layout'
        )->first()->value ?? 'trip-gallery-default';
        return ApiResponse::successObject(
            ['tripGalleryLayout' => $tripGalleryLayout],
            'Customization data fetched successfully'
        );
    }

    private function getForm($formClass)
    {
        $form = $formClass::with("CustomForm")->where('agency_id', userAgency('id'))->first();
        $form = $form ? InquiryFormResource::collection([$form])->resolve()[0] : null;
        return ['form' => $form];
    }

    public function storeMiscellaneous(MiscellaneousRequest $request): JsonResponse
    {
        try {
            /*
             * Auth user Agency
             */
            $agency = userAgency();

            $highlight = TripHighlight::updateOrCreate(
                ['agency_id' => $agency->id],
                ['description' => $request->description]
            );

            $agency_slug = slug($agency->title);

            // Saving inquiry and sold out form
            $this->saveFormData(
                $request,
                $agency->id,
                "inquiryForm",
                TripInquiryForm::class,
                'button_label',
                'button_label_mobile',
                'selectedInquiryButton',
                'inquiryButtonLinkNewTab',
                'buttonLink'
            );
            $this->saveFormData(
                $request,
                $agency->id,
                "soldOutForm",
                TripSoldOutForm::class,
                'sold_out_button_label'

            );

            //store whatsapp number
            $this->storeWhatsAppNumber($request, $agency);


            //update round off discount
            AgencyValue::query()
                ->updateOrCreate(
                    ['agency_id' => $agency->id, 'key' => 'round_off_discount'],
                    ['value' => ($request->roundOffDiscount ?? false)]
                );
            //update itinerary toggle
            AgencyValue::query()
                ->updateOrCreate(
                    ['agency_id' => $agency->id, 'key' => 'itinerary_toggle'],
                    ['value' => ($request->itineraryToggle ?? false)]
                );
            // update booking button label
            AgencyValue::query()
                ->updateOrCreate(
                    ['agency_id' => $agency->id, 'key' => 'booking_button_label'],
                    ['value' => ($request->bookingButtonLabel ?? 'Choose Your Date')]
                );

            $redisService = new RedisService();
            $redisService->delete('trip-inquiry-form');
            $redisService->delete('trip-sold-out-form');
            return ApiResponse::successObject($highlight, 'Tour highlight saved successfully');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    private function storeWhatsAppNumber($request, $agency): void
    {
        if ($request['displayWhatsAppInfo']) {
            $info          = $request->whatsAppInfo;
            $contactNumber = ContactNumber::query()
                ->updateOrCreate(
                    ['agency_id' => $agency->id, 'type' => ContactNumberType::WHATSAPP->value],
                    [
                        'name'    => $info['name'] ?? '',
                        'number'  => $info['number'] ?? '',
                        'tagline' => $info['tagline'] ?? '',
                        'initial_message' => $info['initial_message'] ?? '',
                        'sticky' => $info['sticky'] ?? false,
                    ]
                );
            $contactNumber->galleryable?->delete();
            if (($info['photoId']) ?? false) {
                GalleryService::storeGalleryAssociations($info['photoId'], $contactNumber->id, ContactNumber::class);
            }
        } else {
            $contactNumber = ContactNumber::query()
                ->where('agency_id', $agency->id)
                ->where('type', ContactNumberType::WHATSAPP->value)
                ->first();
            if ($contactNumber) {
                $contactNumber->galleryable?->delete();
                $contactNumber->delete();
            }
        }
    }

    public function saveGalleryLayout(Request $request)
    {
        try {
            $agency = userAgency();
            AgencyValue::query()
                ->updateOrCreate(
                    ['agency_id' => $agency->id, 'key' => 'trip_gallery_layout'],
                    ['value' => $request->tripGalleryLayout]
                );

            $galleries = Gallery::where('agency_id', $agency->id)->get();
            foreach ($galleries as $image) {
                ResizeGalleryImageJob::dispatch($image, $request->tripGalleryLayout);
            }

            return ApiResponse::success([], 'Gallery layout saved successfully');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }
    public function saveFormData($request, $agencyId, $formType, $className, $btnLabel, $btnLabelMobile=null, $selectedInquiryButton=null, $inquiryButtonLinkNewTab=null, $buttonLink=null)
    {
       
        if ($request->has($formType) && !empty($request->$formType) && $customForm = CustomForm::where([
            'agency_id' => $agencyId,
            'slug' => $request->$formType['slug']
        ])->first()) {
           
            $data = [
                'custom_form_id' => $customForm->id,
                'button_label' => $request->$btnLabel ?? 'Ask a Question',
            ];
            
            // Only add fields that exist in the model
            if ($btnLabelMobile && $className === TripInquiryForm::class) {
                $data['button_label_mobile'] = $request[$btnLabelMobile] ?? 'Need help with booking?';
            }
            
            if ($selectedInquiryButton && $className === TripInquiryForm::class) {
                $data['selected_inquiry_button'] = $request->$selectedInquiryButton ?? null;
            }
            
            if ($inquiryButtonLinkNewTab && $className === TripInquiryForm::class) {
                $data['inquiry_button_link_new_tab'] = $request->$inquiryButtonLinkNewTab ?? false;
            }
            
            if ($buttonLink && $className === TripInquiryForm::class) {
                $data['button_link'] = $request->$buttonLink ?? null;
            }
           
            $className::updateOrCreate(
                ['agency_id' => $agencyId],
                $data
            );
        } else {
            $form = $className::where('agency_id', $agencyId)->first();
            if ($form) {
                $form->delete();
            }
        }
    }

    public function switchAgency(Request $request)
    {
        $request->validate([
            'agency_id' => 'nullable|integer'
        ]);

        $agencyId = $request->agency_id;
        $authUser = auth()->user();

        /**
         * if agency id is null, then remove agency id from user
         * which redirects user to agency-info page for creating new agency
         */
        if (blank($agencyId)) {
            $authUser->agency_id = null;
            $authUser->save();
            return ApiResponse::success([], 'Agency switched successfully');
        }

        $userAgency = UserAgency::where('user_id', $authUser->id)->where('agency_id', $agencyId)->first();

        /**
         * Check if user has agency.
         */
        if (!$userAgency) {
            return ApiResponse::error([], 'Agency not found.');
        }

        /**
         * Update user agency id
         */
        if ($userAgency) {
            $authUser->agency_id = $agencyId ?: null;
            $authUser->save();
            return ApiResponse::success([], 'Agency switched successfully');
        }
        return ApiResponse::error([], 'Agency not found');
    }

    public function toggleSitePassword(Request $request)
    {
        $request->validate([
            'has_site_password' => 'boolean|required'
        ]);

        try {
            $agency                    = userAgency();
            $agency->has_site_password = $request->has_site_password ? 1 : 0;
            $agency->save();
            return ApiResponse::success([], 'Saved');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    public function removeAgency()
    {
        $agency = userAgency();
        if($agency){
            if ($agency->id == auth()->user()->agency_id) {
                $user_agency = UserAgency::where('user_id', auth()->user()->id)->first();
                if ($user_agency) {
                    $authUser = auth()->user();
                    $authUser->agency_id = $user_agency->agency_id ?: null;
                    $authUser->save();
                }
                DB::table('agencies')->where('id', $agency->id)->delete();
                return ApiResponse::success([], 'Agency removed successfully');
            }
        }
        return ApiResponse::success([], 'Agency not found');
    }

    /**
     * Save WhatsApp settings
     */
    public function saveWhatsAppSettings(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'displayWhatsAppInfo' => 'boolean',
                'whatsAppInfo' => 'nullable|array',
                'whatsAppInfo.name' => 'required_if:displayWhatsAppInfo,true|nullable|string|max:255',
                'whatsAppInfo.number' => 'required_if:displayWhatsAppInfo,true|nullable|string|max:20|regex:/^\+\d{1,3}-\d{7,15}$/',
                'whatsAppInfo.tagline' => 'nullable|string|max:255',
                'whatsAppInfo.initial_message' => 'nullable|string|max:500',
                'whatsAppInfo.sticky' => 'boolean',
                'whatsAppInfo.photoId' => 'nullable|string',
            ], [
                'whatsAppInfo.name.required_if' => 'The name field is required when WhatsApp info is displayed.',
                'whatsAppInfo.number.required_if' => 'The number field is required when WhatsApp info is displayed.',
                'whatsAppInfo.number.regex' => 'The number field must be in the format +1-2345678901 (country code-number).',
            ]);

            $agency = userAgency();
            $this->storeWhatsAppNumber($request, $agency);

            return ApiResponse::success([], 'WhatsApp settings saved successfully');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    /**
     * Get WhatsApp settings
     */
    public function getWhatsAppSettings(): JsonResponse
    {
        try {
            $agency = userAgency();
            $whatsAppInfo = ContactNumber::where('agency_id', $agency->id)
                ->where('type', ContactNumberType::WHATSAPP->value)
                ->first();

            if ($whatsAppInfo) {
                $whatsAppInfo->photo = $whatsAppInfo->galleryable?->image;
                if ($whatsAppInfo->photo) {
                    $whatsAppInfo->photoId = $whatsAppInfo->photo->id;
                    $whatsAppInfo->photo->path = GalleryService::getFullStorageImagePath($whatsAppInfo->galleryable?->image?->full_path);
                }
            }

            return ApiResponse::successObject([
                'displayWhatsAppInfo' => $whatsAppInfo ? true : false,
                'whatsAppInfo' => $whatsAppInfo
            ], 'WhatsApp settings fetched successfully');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    /**
     * Save form settings
     */
    public function saveFormSettings(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'inquiryForm' => 'nullable|array',
                'button_label' => 'nullable|string|max:255',
                'button_label_mobile' => 'nullable|string|max:255',
                'soldOutForm' => 'nullable|array',
                'sold_out_button_label' => 'nullable|string|max:255',
                'bookingButtonLabel' => 'nullable|string|max:255',
                'selectedInquiryButton' => 'nullable|string|in:inquiry-form,link',
                'inquiryButtonLinkNewTab' => 'boolean',
                'buttonLink' => 'required_if:selectedInquiryButton,link|nullable|string|url',
            ], [
                'buttonLink.required_if' => 'The button link is required when inquiry button type is set to link.',
                'buttonLink.url' => 'The button link must be a valid URL.',
            ]);

            $agency = userAgency();

            // Saving inquiry and sold out form
            $this->saveFormData(
                $request,
                $agency->id,
                "inquiryForm",
                TripInquiryForm::class,
                'button_label',
                'button_label_mobile',
                'selectedInquiryButton',
                'inquiryButtonLinkNewTab',
                'buttonLink'
            );
            $this->saveFormData(
                $request,
                $agency->id,
                "soldOutForm",
                TripSoldOutForm::class,
                'sold_out_button_label'
            );

            // update booking button label
            AgencyValue::query()
                ->updateOrCreate(
                    ['agency_id' => $agency->id, 'key' => 'booking_button_label'],
                    ['value' => ($request->bookingButtonLabel ?? 'Choose Your Date')]
                );

            $redisService = new RedisService();
            $redisService->delete('trip-inquiry-form');
            $redisService->delete('trip-sold-out-form');

            return ApiResponse::success([], 'Form settings saved successfully');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    /**
     * Get form settings
     */
    public function getFormSettings(): JsonResponse
    {
        try {
            $inquiryForm = $this->getForm(TripInquiryForm::class);
            $soldOutForm = $this->getForm(TripSoldOutForm::class);
            $customForms = CustomForm::select('title', 'slug')
                ->where(['agency_id' => userAgency('id'), 'is_active' => true])
                ->get();
            $agencyValues = AgencyValue::where('agency_id', userAgency('id'))->get();
            $bookingButtonLabel = $agencyValues->where('key', 'booking_button_label')->first()->value ?? 'Choose Your Date';
            
            // Include WhatsApp info for backward compatibility
            $whatsAppInfo = ContactNumber::where('agency_id', userAgency('id'))
                ->where('type', ContactNumberType::WHATSAPP->value)
                ->first();
            if ($whatsAppInfo) {
                $whatsAppInfo->photo = $whatsAppInfo->galleryable?->image;
                if ($whatsAppInfo->photo) {
                    $whatsAppInfo->photoId = $whatsAppInfo->photo->id;
                    $whatsAppInfo->photo->path = GalleryService::getFullStorageImagePath($whatsAppInfo->galleryable?->image?->full_path);
                }
            }

            return ApiResponse::successObject([
                'inquiryForm' => $inquiryForm,
                'soldOutForm' => $soldOutForm,
                'customForms' => $customForms,
                'bookingButtonLabel' => $bookingButtonLabel,
                'whatsAppInfo' => $whatsAppInfo,
            ], 'Form settings fetched successfully');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    /**
     * Save traveler login settings
     */
    public function saveTravelerLoginSettings(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string|max:1000',
            ]);

            $seo = Seo::query()
                ->where("agency_id", userAgency('id'))
                ->first();

            if (!$seo) {
                return ApiResponse::error([], 'SEO not found');
            }

            $seo->seoDetails()->updateOrCreate([
                'seo_page_type_id' => SeoPageType::where('identifier', 'account')->first()->id,
            ], [
                'title' => $request->title,
                'description' => $request->description,
            ]);

            return ApiResponse::success([], 'Traveler login settings saved successfully');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    /**
     * Get traveler login settings
     */
    public function getTravelerLoginSettings(): JsonResponse
    {
        try {
            $seo = Seo::query()
                ->where("agency_id", userAgency('id'))
                ->first();

            if (!$seo) {
                return ApiResponse::error([], 'SEO not found');
            }

            $seoDetail = $seo->seoDetails()
                ->whereHas('seoPageType', function ($query) {
                    $query->where('identifier', 'account');
                })
                ->first();

            return ApiResponse::successObject([
                'title' => $seoDetail->title ?? 'Traveler Login',
                'description' => $seoDetail->description ?? 'Please log in if you\'ve already made a booking. Your login details were emailed to you after your booking was confirmed.',
            ], 'Traveler login settings fetched successfully');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    /**
     * Save display preferences
     */
    public function saveDisplayPreferences(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'roundOffDiscount' => 'required|integer|in:0,1',
                'itineraryToggle' => 'required|integer|in:0,1',
            ]);

            $agency = userAgency();

            //update round off discount
            AgencyValue::query()
                ->updateOrCreate(
                    ['agency_id' => $agency->id, 'key' => 'round_off_discount'],
                    ['value' => (int) $request->roundOffDiscount]
                );
            
            //update itinerary toggle
            AgencyValue::query()
                ->updateOrCreate(
                    ['agency_id' => $agency->id, 'key' => 'itinerary_toggle'],
                    ['value' => (int) $request->itineraryToggle]
                );

            return ApiResponse::success([], 'Display preferences saved successfully');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    /**
     * Get display preferences
     */
    public function getDisplayPreferences(): JsonResponse
    {
        try {
            $agency = userAgency();
            $agencyValues = AgencyValue::where('agency_id', $agency->id)->get();
            
            $itineraryToggle = (int) ($agencyValues->where('key', 'itinerary_toggle')->first()->value ?? 0);
            $roundOffDiscount = (int) ($agencyValues->where('key', 'round_off_discount')->first()->value ?? 1);

            return ApiResponse::successObject([
                'roundOffDiscount' => $roundOffDiscount,
                'itineraryToggle' => $itineraryToggle,
            ], 'Display preferences fetched successfully');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    /**
     * Save tour highlights
     */
    public function saveTourHighlights(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'description' => 'nullable|string',
            ]);

            $agency = userAgency();

            $highlight = TripHighlight::updateOrCreate(
                ['agency_id' => $agency->id],
                ['description' => $request->description]
            );

            return ApiResponse::successObject($highlight, 'Tour highlights saved successfully');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    /**
     * Get tour highlights
     */
    public function getTourHighlights(): JsonResponse
    {
        try {
            $agency = userAgency();
            $highlight = TripHighlight::where('agency_id', $agency->id)->first();

            return ApiResponse::successObject([
                'description' => $highlight ? $highlight->description : null,
            ], 'Tour highlights fetched successfully');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }
}
