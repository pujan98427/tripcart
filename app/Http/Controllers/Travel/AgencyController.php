<?php

namespace App\Http\Controllers\Travel;

use App\Enums\ContactNumberType;
use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Http\Requests\MiscellaneousRequest;
use App\Http\Requests\Travel\AgencyStoreRequest;
use App\Http\Resources\InquiryFormResource;
use App\Jobs\CheckDomainStatus;
use App\Jobs\ProcessTripPriceCategoryJob;
use App\Models\Agency;
use App\Models\AgencyValue;
use App\Models\ContactNumber;
use App\Models\CustomForm;
use App\Models\TripHighlight;
use App\Models\TripInquiryForm;
use App\Models\TripSoldOutForm;
use App\Models\UserAgency;
use App\Models\Gallery;
use App\Models\Galleryable;
use App\Notifications\CustomDomainRequestMail;
use App\Response\ApiResponse;
use App\Services\Booking\BookingService;
use App\Services\CloudFlare;
use App\Services\GalleryService;
use App\Services\InitialResourceCreatorService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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
            $agency->currency      = '$';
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
            "stage"         => "required|string",
            "customDomain"  => [
                "url", "nullable", "string", Rule::unique('agencies', 'custom_domain')->ignore(userAgency()->id)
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
            "phone_code"    => "required|string",
            "phone_number"  => "required|string",
            "country"       => "required",
            "timezone_id"   => "nullable|integer"
        ]);

        $agency = userAgency();

        $agency->address1      = $request->streetAddress;
        $agency->city          = $request->city;
        $agency->state         = $request->state;
        $agency->zipcode       = $request->zipCode;
        $agency->country_id    = $request->country;
        $agency->phone_code    = $request->phone_code;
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
            'custom_domain'     => $agency->custom_domain ? preg_replace('/^https?:\/\//', '',
                $agency->custom_domain) : null,
            'nameserver_1'      => $agency->cloudflare_nameserver_1,
            'nameserver_2'      => $agency->cloudflare_nameserver_2,
        ], 'Domain information fetched');
    }

    public function updateDomain(Request $request)
    {
        if (RateLimiter::tooManyAttempts(throttleKey('domain-update'), 5)) {
            return ApiResponse::error([], 'Too many requests, please try again later.',
                Response::HTTP_TOO_MANY_REQUESTS);
        }
        try {
            $agency = userAgency();

            if ($request->custom_domain && !preg_match('/^https?:\/\//', $request->custom_domain)) {
                $request->merge(['custom_domain' => 'https://'.$request->input('custom_domain')]);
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
        $itineraryToggle = $agencyValues->where('key', 'itinerary_toggle')->first()->value ?? false;
        $roundOffDiscount = $agencyValues->where('key', 'round_off_discount')->first()->value ?? 1;
        $whatsAppInfo = ContactNumber::where('agency_id', userAgency('id'))->where('type', ContactNumberType::WHATSAPP->value)->first();
        return ApiResponse::successObject([
            'inquiryForm'      => $inquiryForm,
            'soldOutForm'      => $soldOutForm,
            'customForms'      => $customForms,
            'roundOffDiscount' => $roundOffDiscount,
            'itineraryToggle'  => $itineraryToggle,
            'whatsAppInfo'     => $whatsAppInfo,
        ], 'Form data fetched successfully');
    }

    public function getCustomizationData()
    {
        $agencyValues      = AgencyValue::where('agency_id', userAgency('id'))->get();
        $tripGalleryLayout = $agencyValues->where('key',
            'trip_gallery_layout')->first()->value ?? 'trip-gallery-default';
        return ApiResponse::successObject(['tripGalleryLayout' => $tripGalleryLayout],
            'Customization data fetched successfully');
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

            $highlight = TripHighlight::updateOrCreate(['agency_id' => $agency->id],
                ['description' => $request->description]);

            $agency_slug = slug($agency->title);

            // Saving inquiry and sold out form
            $this->saveFormData($request, $agency->id, "trip_inquiry_form_$agency_slug", TripInquiryForm::class,
                'button_label');
            $this->saveFormData($request, $agency->id, "trip_sold_out_form_$agency_slug", TripSoldOutForm::class,
                'sold_out_button_label');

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
            /*
             * Auth user Agency
             */
            $agency = userAgency();
            //update gallery  layout
            AgencyValue::query()
                ->updateOrCreate(
                    ['agency_id' => $agency->id, 'key' => 'trip_gallery_layout'],
                    ['value' => $request->tripGalleryLayout]
                );
            if ($request->tripGalleryLayout == 'trip-gallery-three') {
                $galleries = Gallery::where('agency_id', $agency->id)->get();
                foreach ($galleries as $image) {
                    $fileLocation = 'storage/'.storageOrigin('gallery', auth()->user()->id).'/'.$image->image;
                    if (file_exists($fileLocation)) {
                        if (file_exists('storage/tour-thumbnails/'.$image->image)) {
                            unlink('storage/tour-thumbnails/'.$image->image);
                        }
                        $file           = file_get_contents($fileLocation);
                        $manager        = new ImageManager(new Driver());
                        $thumbnailImage = $manager->read($file);
                        $targetWidth = 318;
                        $targetHeight = 423;
                        $thumbnailImage->resize($targetWidth, $targetHeight, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        });
<<<<<<< HEAD
                        $thumbnailPath = 'storage/tour-thumbnails/'.$image->image;
=======
                        $cropX = ($thumbnailImage->width() - $targetWidth) / 2;
                        $cropY = ($thumbnailImage->height() - $targetHeight) / 2;

                        // Crop the image to the exact target size
                        $thumbnailImage->crop($targetWidth, $targetHeight, (int)$cropX, (int)$cropY);

                        $thumbnailPath = 'storage/tour-thumbnails/' . $image->image;
>>>>>>> 448fa6bd7 (style: fixed image crop size)
                        $thumbnailImage->save($thumbnailPath);
                        Galleryable::whereGalleryId($image->id)->update(['thumbnail_path' => $thumbnailPath]);
                    }
                    
                }
            }
            else{
                $galleries = Gallery::where('agency_id', $agency->id)->get();
                foreach ($galleries as $image) {
                    $fileLocation = 'storage/' . storageOrigin('gallery', auth()->user()->id) . '/' . $image->image;
                    if (file_exists($fileLocation)) {
                        if (file_exists('storage/tour-thumbnails/' . $image->image)) {
                            unlink('storage/tour-thumbnails/' . $image->image);
                        }
                        $file = file_get_contents($fileLocation);
                        $manager = new ImageManager(new Driver());
                        $thumbnailImage = $manager->read($file);
                        $targetWidth = 500;
                        $targetHeight = 500;
                        $thumbnailImage->resize($targetWidth, $targetHeight, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        });
                        $cropX = ($thumbnailImage->width() - $targetWidth) / 2;
                        $cropY = ($thumbnailImage->height() - $targetHeight) / 2;

                        // Crop the image to the exact target size
                        $thumbnailImage->crop($targetWidth, $targetHeight, (int)$cropX, (int)$cropY);
                        
                        $thumbnailPath = 'storage/tour-thumbnails/' . $image->image;
                        $thumbnailImage->save($thumbnailPath);
                        Galleryable::whereGalleryId($image->id)->update(['thumbnail_path' => $thumbnailPath]);
                    }
                    
                }
            }
            return ApiResponse::success([], 'Gallery layout saved successfully');
        } catch (Exception $e) {
            return ApiResponse::error([], $e->getMessage());
        }
    }

    public function saveFormData($request, $agencyId, $formType, $className, $btnLabel)
    {
        if ($request->has($formType) && !empty($request->$formType) && $customForm = CustomForm::where([
                'agency_id' => $agencyId, 'slug' => $request->$formType['slug']
            ])->first()) {
            $className::updateOrCreate(
                ['agency_id' => $agencyId],
                ['custom_form_id' => $customForm->id, 'button_label' => $request->$btnLabel ?? 'Ask a Question']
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
}
