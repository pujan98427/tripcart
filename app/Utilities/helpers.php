<?php

use App\CacheService\AgencyCacheService;
use App\CacheService\CurrencyCacheService;
use App\CacheService\TranslationCacheService;
use App\Enums\PaymentGatewayType;
use App\Http\Resources\AgencySubscriptionResource;
use App\Http\Resources\layoutSettingMapper;
use App\Models\Agency;
use App\Models\AgencySubscription;
use App\Models\Feature;
use App\Models\Country;
use App\Models\Currency;
use App\Models\GatewayMethod;
use App\Models\PaymentGateway;
use App\Models\PaymentLabel;
use App\Models\PaymentPlan;
use App\Models\SequenceEntry;
use App\Models\Translation;
use App\Models\TripPrice;
use App\Models\User;
use App\Models\AgencyCurrencySetting;
use App\Models\Builder\CheckoutFormTraveler;
use App\Models\UserAgency;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Cashier\Cashier;
use Stripe\Stripe;
use App\Services\Redis\Client\RedisService as ClientRedisService;
use App\Services\Redis\Agency\RedisService as AgencyRedisService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Generate the throttle key.
 *
 * @return string
 */
if (!function_exists('trailSlash')) {
    /**
     * Add a trailing slash to a given URL if not already present.
     *
     * @param string $url The input URL.
     * @return string The URL with a trailing slash.
     */
    function trailSlash($url)
    {
        return rtrim($url, '/') . '/';
    }
}

if (!function_exists('flatten')) {
    function flatten($array)
    {
        return Arr::flatten($array, 1);
    }
}


if (!function_exists('dataVal')) {
    /**
     * Retrieves a value from an array or object based on the given key.
     *
     * @param array|object $data The data source (array or object).
     * @param string $key The key or property name to retrieve.
     * @return mixed Returns the value if found, otherwise an empty string.
     */
    function dataVal($data = [], string $key = '')
    {
        if (!empty($data) && $key !== '') {
            if (is_array($data) && array_key_exists($key, $data)) {
                return $data[$key];
            }

            if (is_object($data) && property_exists($data, $key)) {
                return $data->$key;
            }
        }
        return '';
    }
}

/**
 * Generate a secure, alphanumeric payment flag.
 *
 * @param int $length
 * @return string
 */

if (!function_exists('generateFlag')) {
    function generateFlag(int $length = 10): string
    {
        $randomString = substr(str_shuffle(str_repeat(env('APP_KEY'), $length)), 0, $length);
        $cleanString = preg_replace('/[^a-zA-Z0-9]/', '', $randomString);

        if (strlen($cleanString) < $length) {
            $additionalChars = str_shuffle(str_repeat('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', $length));
            $cleanString .= substr($additionalChars, 0, $length - strlen($cleanString));
        }

        return substr($cleanString, 0, $length);
    }
}

if (!function_exists('throttleKey')) {
    function throttleKey($key = '')
    {
        return Str::lower(request()->ip()) . "|$key";
    }
}
// If you need to improve this function, please create a new one instead of modifying it.
if (!function_exists('encode')) {
    function encode($data = '')
    {
        $key = config('travel-sass.encryption.key');
        $iv = config('travel-sass.encryption.iv');
        $data = strval($data);
        $encrypted = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);
        $encoded_data = base64_encode($encrypted);
        $encoded_data = rtrim($encoded_data, '=');
        $encoded_data = str_replace('/', '_', $encoded_data);
        $encoded_data = str_replace('+', '-', $encoded_data);
        return $encoded_data;
    }
}
// If you need to improve this function, please create a new one instead of modifying it.
if (!function_exists('decode')) {
    function decode($data = '')
    {
        $data = str_replace('_', '/', $data);
        $data = str_replace('-', '+', $data);
        $padding = strlen($data) % 4;
        if ($padding) {
            $data .= str_repeat('=', 4 - $padding);
        }
        $decoded_data = base64_decode($data);
        if ($decoded_data === false) {
            return '';
        }
        $key = config('travel-sass.encryption.key');
        $iv = config('travel-sass.encryption.iv');
        $decrypted = openssl_decrypt($decoded_data, 'aes-256-cbc', $key, 0, $iv);
        return $decrypted;
    }
}

if (!function_exists('agencyLanguage')) {
    function agencyLanguage()
    {
        if ($agency = agency()) {
            return ($agency?->language->country_code) ?? 'en-GB';
        }
    }
}

if (!function_exists('generateMonthlyArray')) {
    function generateMonthlyArray()
    {
        // Initialize the starting date and end date
        $startDate = new DateTime('first day of this month'); // 'first day of this month' gives the current month
        $endDate = new DateTime('first day of this month');
        $endDate->modify('+11 months'); // Add 11 months to cover till July next year

        // Initialize an empty array to store the result
        $monthlyArray = [];

        // Loop through each month from start to end date
        while ($startDate <= $endDate) {
            $key = $startDate->format('F, Y'); // Format for the key 'Month, Year'
            $redisService = new ClientRedisService;
            $translations = $redisService->get('translations');
            if (empty($translations)) {
                $agencyTranslations = [];
                if ($agency = agency()) {
                    $translations = Translation::with(['agencyTranslations' => function ($query) use ($agency) {
                        $query->where(['agency_id' => $agency->id, 'language_id' => $agency->language_id]);
                    }])->get();
                    $agencyTranslations = $translations->mapWithKeys(function ($translation) {
                        // Check if agencyTranslations exists and has a translated_value
                        $translatedValue = optional($translation->agencyTranslations->first())->translated_value;
                        // Use translated_value if present, otherwise fallback to the keyword
                        return [$translation->keywords => $translatedValue ?? $translation->keywords];
                    })->toArray();
                }
                //check if agencyTranslation is empty array or not
                if (empty($agencyTranslations)) {
                    $agencyTranslations = Translation::pluck('english', 'keywords')->toArray();
                }
                $redisService->set('translations', $agencyTranslations);
                $translations = $redisService->get('translations');
            }
            $key = translation($startDate->format('F')) . ', ' . $startDate->format('Y');
            $value = $startDate->format('Y-m'); // Format for the value 'YYYY-MM'

            // Add the formatted date to the array
            $monthlyArray[$key] = $value;

            // Move to the next month
            $startDate->modify('+1 month');
        }
        return $monthlyArray;
    }
}

//make a helper function to get translation for given string

if (!function_exists('storageOrigin')) {
    function storageOrigin($origin = 'gallery', $userID = '')
    {
        $userID = $userID ?: auth()->id();
        if ($userID) {
            $agencyID = User::find($userID)->agency_id;
            $storage_location = encode("agency-$agencyID-$origin");
            return $storage_location;
        }
        if ($agencyID = agency('id')) {
            return encode("agency-$agencyID-$origin");
        }
    }
}

if (!function_exists('domainToFullURL')) {
    function domainToFullURL($domain = '')
    { 
        if ($domain) {
            if (filter_var($domain, FILTER_VALIDATE_URL)) {
                return $domain;
            } else {
                return 'https://' . ltrim($domain, '/');
            }
        }
        return '';
    }
}


if (!function_exists('secureURL')) {
    function secureURL($url = '')
    {
        if ($url) {
            if (isDevEnv()) {
                return $url;
            }
            if (filter_var($url, FILTER_VALIDATE_URL)) {
                // Check if the URL starts with http and replace it with https
                return preg_replace('/^http:/i', 'https:', $url);
            } else {
                // Use Laravel's secure_url helper for paths
                return secure_url($url);
            }
        }
        return '';
    }
}

if (!function_exists('layoutSettings')) {
    function layoutSettings()
    {
        $agencyID = agency('id');

        $results = DB::table('user_page_blocks')
            ->where('agency_id', $agencyID)
            ->select(DB::raw("JSON_EXTRACT(settings, '$[*].layout_settings') AS layout_settings"))
            ->where(function ($query) {
                $query->whereRaw("JSON_SEARCH(settings, 'one', 'site_logo') IS NOT NULL")
                    ->orWhereRaw("JSON_SEARCH(settings, 'one', 'site_favicon') IS NOT NULL")
                    ->orWhereRaw("JSON_SEARCH(settings, 'one', 'site_title') IS NOT NULL")
                    ->orWhereRaw("JSON_SEARCH(settings, 'one', 'contact_information') IS NOT NULL")
                    ->orWhereRaw("JSON_SEARCH(settings, 'one', 'header_social_network') IS NOT NULL");
            })
            ->first();
        // Checking if results exist and contain layout settings
        if (!$results || empty($results->layout_settings)) {
            return [];
        }

        // Parsing and filtering relevant layout settings
        $layoutSettings = collect(json_decode($results->layout_settings)[0])
            ->whereIn('name', ['site_logo', 'site_favicon', 'site_title', 'contact_information', 'header_social_network']);

        // Mapping layout settings using a mapper class
        $layoutSettingMapper = new LayoutSettingMapper($layoutSettings);
        $settings =  $layoutSettingMapper->toArray();
        return $settings;
    }
}

if (!function_exists('getAgencyLogo')) {
    function getAgencyLogo()
    {
        $ls = layoutSettings();
        $logo = null;
        if (
            $siteLogo = collect($ls)
            ->where("slug", "site_logo")
            ->first()
        ) {
            $logo = $siteLogo["options"]["path"];
        }
        return $logo;
    }
}

if (!function_exists('isExceeded')) {
    function isExceeded($feature = '', $agencyID = null)
    {
        if ($feature) {
            $usages = agencyUsages($agencyID);
            switch (strtolower(trim($feature))) {
                case 'storage':
                    if (isset($usages['storage_used_percentage'])) {
                        return $usages['storage_used_percentage'] >= 100;
                    }
                    break;
                default:
                    break;
            }
        }
        return true;
    }
}

if (!function_exists('agencyUsages')) {
    function agencyUsages($agencyID = null)
    {
        try {
            $current_subscription = currentSubscription($agencyID);
            if ($current_subscription) {
                return planUsagesMapper($current_subscription, $agencyID);
            }
            return basicPlanUsages($agencyID);
        } catch (\Exception $e) {
            return [
                'status' => 'failed',
                'message' => $e->getMessage()
            ];
        }
    }
}


if (!function_exists('basicPlanUsages')) {
    function basicPlanUsages($agencyID = null)
    {
        $plan = PaymentPlan::select('features')->first();
        $features = collect($plan->features)
            ->whereIn('slug', [
                'files-storage',
                'team-members',
                'email-notifications',
                'accommodation',
                'deposit-payment',
                'booking-fee',
                'discount-coupon',
                'custom-payment',
                'custom-booking-link',
                'white-label',
                'access-credentials',
                'webhooks',
                'travel-insurance'
            ])
            ->mapWithKeys(function ($feature) {
                $key = str_replace('-', '_', $feature['slug']) . "_size";
                return [$key => $feature['size']];
            })
            ->toArray();
        return planUsagesMapper($features, $agencyID, true);
    }
}


if (!function_exists('planUsagesMapper')) {
    function planUsagesMapper($features, $agencyID = null, $isBasicPlanUsages = false)
    {
        $isBasicPlanToTrialAccess = config('travel-sass.allow_basic_plan_to_trial_access');
        if ($isBasicPlanUsages && !$isBasicPlanToTrialAccess) {
            $email_size = config('travel-sass.allowed_email_notifications_size_to_trial_access');
            $team_size = config('travel-sass.allowed_team_members_size_to_trial_access');
            $storage_space = config('travel-sass.allowed_files_storage_size_to_trial_access');
            $depositPayment = config('travel-sass.allowed_deposit_payment_size_to_trial_access');
            $accommodation = config('travel-sass.allowed_accommodation_size_to_trial_access');
            $travelInsurance = config('travel-sass.allowed_travel_insurance');
            $bookingFee = config('travel-sass.allowed_booking_fee_size_to_trial_access');
            $discountCoupon = config('travel-sass.allowed_discount_coupon_trial_access');
            $customPayment = config('travel-sass.allowed_custom_payment_trial_access');
            $customBookingLink = config('travel-sass.allowed_custom_booking_link_trial_access');
            $whiteLabel = config('travel-sass.allowed_white_label_trial_access');
            $accessCredentials = config('travel-sass.allowed_access_credentials_trial_access');
            $webhooks = config('travel-sass.allowed_webhooks_trial_access');
            $travelInsurance = config('travel-sass.allowed_travel_insurance_trial_access');
        } else {
            $email_size = $features['email_notifications_size'] ?? config('travel-sass.allowed_email_notifications_size_to_trial_access');
            $team_size = $features['team_members_size'] ?? config('travel-sass.allowed_team_members_size_to_trial_access');
            $storage_space = $features['files_storage_size'] ?? config('travel-sass.allowed_files_storage_size_to_trial_access');
            $depositPayment = $features['deposit_payment_size'] ?? config('travel-sass.allowed_deposit_payment_size_to_trial_access');
            $accommodation = $features['accommodation_size'] ?? config('travel-sass.allowed_accommodation_size_to_trial_access');
            $travelInsurance = $features['travel_insurance'] ?? config('travel-sass.allowed_travel_insurance');
            $bookingFee = $features['booking_fee_size'] ?? config('travel-sass.allowed_booking_fee_size_to_trial_access');
            $discountCoupon = $features['discount_coupon_size'] ?? config('travel-sass.allowed_discount_coupon_trial_access');
            $customPayment = $features['custom_payment_size'] ?? config('travel-sass.allowed_custom_payment_trial_access');
            $customBookingLink = $features['custom_booking_link_size'] ?? config('travel-sass.allowed_custom_booking_link_trial_access');
            $whiteLabel = $features['white_label_size'] ?? config('travel-sass.allowed_white_label_trial_access');
            $accessCredentials = $features['access_credentials_size'] ?? config('travel-sass.allowed_access_credentials_trial_access');
            $webhooks = $features['webhooks_size'] ?? config('travel-sass.allowed_webhooks_trial_access');
            $travelInsurance = $features['travel_insurance_size'] ?? config('travel-sass.allowed_travel_insurance_trial_access');
        }

        $space_usages = agencyStorageUsages($agencyID);

        if ($agencyID) {
            $email_used = SequenceEntry::where('agency_id', $agencyID)->count();
        } else {
            $email_used = SequenceEntry::filterByAgency()->count();
        }
        $email_used_percentage = 0;
        if ($email_size > 0 && $email_used) {
            $email_used_percentage = round(($email_used / $email_size) * 100, 2);
        }

        /**
         * Get the team used by the agency
         */
        $agencyId = $agencyID ? $agencyID : userAgency('id');
        $team_used = UserAgency::where('agency_id', $agencyId)->count();
        $team_used = $team_used ? $team_used - 1 : $team_used; // Exclude the owner

        $team_used_percentage = 0;
        if ($team_size > 0 && $team_used) {
            $team_used_percentage = round(($team_used / $team_size) * 100, 2);
        }

        $storage_used = 0;
        $storage_used_percentage = 0;
        $storage_used_unit = '';
        if ($space_usages['Gb'] > 0) {
            $storage_used = $space_usages['Gb'];
            $storage_used_unit = 'GB';
            $storage_used_percentage = round(($storage_used / $storage_space) * 100, 2);
        } else if ($space_usages['Mb'] > 0) {
            $storage_used = $space_usages['Mb'];
            $storage_used_percentage = round(($storage_used / ($storage_space * 1024)) * 100, 2);
            $storage_used_unit = 'MB';
        } else if ($space_usages['Kb'] > 0) {
            $storage_used = $space_usages['Kb'];
            $storage_used_percentage = round(($storage_used / ($storage_space * 1024 * 1024)) * 100, 2);
            $storage_used_unit = 'KB';
        } else if ($space_usages['Bytes'] > 0) {
            $storage_used = $space_usages['Bytes'];
            $storage_used_percentage = round(($storage_used / ($storage_space * 1024 * 1024 * 1024)) * 100, 2);
            $storage_used_unit = 'Bytes';
        }
        $bookingLink = false;
        $gatewayStatus = PaymentGateway::with('label')
            ->where('type', PaymentGatewayType::CUSTOM_BOOKING_LINK)
            ->whereHas('label')
            ->first();

        if ($gatewayStatus) {
            $bookingLink = (bool) $gatewayStatus->label->is_active && (bool)$customBookingLink;
        }
        return [
            'storage_space' => $storage_space,
            'storage_used' => $storage_used,
            'storage_used_unit' => $storage_used_unit,
            'storage_used_percentage' => $storage_used_percentage,
            'email_size' => $email_size,
            'email_used' => $email_used,
            'email_used_percentage' => $email_used_percentage,
            'team_size' => $team_size,
            'team_used' => $team_used,
            'team_used_percentage' => $team_used_percentage,
            'deposit_payment' => $depositPayment,
            'accommodation' => $accommodation,
            'booking_fee' => $bookingFee,
            'coupon_discount' => $discountCoupon,
            'custom_payment' => $customPayment,
            'custom_booking_link' => $customBookingLink,
            'booking_link' => $bookingLink,
            'white_label' => (bool) $whiteLabel,
            'access_credentials' => (bool) $accessCredentials,
            'webhooks' => (bool) $webhooks,
            'travel_insurance' => (bool) $travelInsurance,
        ];
    }
}

if (!function_exists('agencyStorageUsages')) {
    function agencyStorageUsages($agencyID = null)
    {
        $storageOrigin = $agencyID ? encode("agency-$agencyID-gallery") : storageOrigin();
        $rootDirectory = "public/$storageOrigin";
        if (Storage::exists($rootDirectory)) {
            $sizeInBytes = directorySize($rootDirectory);
            $sizeInKb    = $sizeInBytes / 1024; // Size in KB
            $sizeInMb    = $sizeInBytes / 1024 / 1024; // Size in MB
            $sizeInGb    = $sizeInBytes / 1024 / 1024 / 1024; // Size in GB
            return [
                'Bytes' => round($sizeInBytes, 2),
                'Kb'    => round($sizeInKb, 2),
                'Mb'    => round($sizeInMb, 2),
                'Gb'    => round($sizeInGb, 2)
            ];
        }
        return [
            'Bytes' => 0,
            'Kb'    => 0,
            'Mb'    => 0,
            'Gb'    => 0
        ];
    }
}


if (!function_exists('directorySize')) {
    function directorySize($directory)
    {
        $totalSize = 0;
        // Get all files in the directory
        $files = Storage::files($directory);
        // Calculate size of each file
        foreach ($files as $file) {
            $totalSize += Storage::size($file);
        }
        // Get all subdirectories in the directory
        $directories = Storage::directories($directory);
        // Recursively calculate size of each subdirectory
        foreach ($directories as $dir) {
            $totalSize += directorySize($dir);
        }
        return $totalSize;
    }
}

if (!function_exists('issetVal')) {
    function issetVal($check, $field = '')
    {
        if (isset($check)) {
            if ($field) {
                return isset($check[$field]) ? $check[$field] : '';
            }
            return $check ? $check : '';
        }
        return '';
    }
}
if (!function_exists('slug')) {
    function slug($title = '')
    {
        return $title ? Str::slug($title) : '';
    }
}
if (!function_exists('defaultHeaderLink')) {
    function defaultHeaderLink($link = '')
    {
        $skipExploreLinks = ['/'];
        if (!in_array($link, $skipExploreLinks)) {
            return str_replace('//', '/', "/explore/$link");
        }
        return $link;
    }
}
if (!function_exists('hostOrigin')) {
    function hostOrigin()
    {
        return request()->getSchemeAndHttpHost();
    }
}

if (!function_exists('domain')) {
    function domain()
    {
        $host      = hostOrigin();
        $protocols = array("http://", "https://");
        return $host = str_replace($protocols, "", $host);
    }
}

if (!function_exists('clientDomainKey')) {
    function clientDomainKey()
    {
        $hostingDomain = str_replace(["http://", "https://"], "", env('HOSTING_DOMAIN'));
        $clientDomain = str_replace(["http://", "https://", $hostingDomain], "", hostOrigin());
        return str_replace([":", "."], "", $clientDomain);
    }
}

if (!function_exists('authUserDomainKey')) {
    function authUserDomainKey()
    {
        if (auth()->check() && $user = auth()->user()) {
            $agency = Agency::select('has_custom_domain', 'domain', 'custom_domain')->find($user->agency_id);
            if (!$agency) {
                return "domain_key_$user->id";
            }
            $domain = "";
            if ((int)$agency->has_custom_domain == 0) {
                $domain = trim($agency->domain);
            } else {
                $protocols = array("http://", "https://");
                $domain = trim(str_replace($protocols, "", $agency->custom_domain));
            }
            $key = str_replace([":", "."], "", $domain);
            return $key;
        }
        return clientDomainKey();
    }
}

if (!function_exists('userDomain')) {
    function userDomain()
    {
        if (auth()->check()) {
            $agency = userAgency();
            if ($agency->has_custom_domain == true && $agency->custom_domain) {
                return $agency->custom_domain;
            }
            return "https://" . $agency->domain . '.' . env('HOSTING_DOMAIN_URL');
        }
        return hostOrigin();
    }
}

if (!function_exists('domainName')) {
    function domainName()
    {
        $domaineExploded = explode('.', domain());
        return isDomain() ? $domaineExploded[0] : domain();
    }
}
if (!function_exists('isDomain')) {
    function isDomain()
    {
        $HOSTING_DOMAIN_URL = env('HOSTING_DOMAIN_URL');
        return str_contains(domain(), explode('.', $HOSTING_DOMAIN_URL)[0]) || str_contains(domain(), 'codewingproducts');
    }
}

if (!function_exists('agency')) {
    function agency($field = '')
    {
        if (!app()->runningInConsole()) {
            $redisService = new ClientRedisService;
            $cacheService = new AgencyCacheService;
            $agency = $redisService->get('agency');
            if (!$agency) {
                $agency = Agency::with(["currencySetting.currency", 'countryDetails', 'agencyValues', "defaultOfManyMenu" => fn($q) => $q->with([
                    'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id')
                ]), "seo", "feature"])->filterByDomain()->first();
                if ($agency) {
                    $cacheService->updateCache($agency);
                    $agency = $redisService->get('agency');
                }
            }
            if (!$agency) {
                return null;
            }
            if ($field) {
                return $agency->$field;
            }
            return $agency;
        }
    }
}

if (!function_exists('acceptedPaymentGateways')) {
    function acceptedPaymentGateways()
    {
        if (!app()->runningInConsole()) {
            return PaymentLabel::where(['agency_id' => agency('id'), 'is_active' => true])->select('payment_gateway_id', 'payment_label')->get();
        }
        return [];
    }
}

if (!function_exists('agencyPriceRange')) {
    function agencyPriceRange()
    {
        if (!app()->runningInConsole()) {
            $agency = agency();
            $minPrice = TripPrice::whereHas('Trip', function ($query) use ($agency) {
                $query->where('agency_id', $agency->id);
            })->min('selling_price');
            $maxPrice = TripPrice::whereHas('Trip', function ($query) use ($agency) {
                $query->where('agency_id', $agency->id);
            })->max('selling_price');
            return $minPrice > $maxPrice ? "$maxPrice-$minPrice" : "$minPrice-$maxPrice";
        }
        return "";
    }
}

if (!function_exists('agencyPaymentMethods')) {
    function agencyPaymentMethods()
    {
        $gatewayMethod = [];
        $agency = agency();
        $methodSlugs = [];
        if ($agency && isset($agency->defaultGatewayMethodConset) && $agency->defaultGatewayMethodConset) {
            $methodSlugs = $agency->defaultGatewayMethodConset->gateway_methods ?? [];
        }
        if ($methodSlugs) {
            $gatewayMethod = GatewayMethod::whereIn('slug', $methodSlugs)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['name', 'slug', 'icon']);
        }
        return $gatewayMethod ? $gatewayMethod : [];
    }
}

//for backend
if (!function_exists('userAgency')) {
    function userAgency($field = '')
    {
        if (auth()->check()) {
            $redisService = new AgencyRedisService;
            $cacheService = new AgencyCacheService;
            $agency = $redisService->get('agency');
            if (!$agency) {
                if ($field == 'id') {
                    return auth()->user()->agency_id;
                }
                $cacheService->updateCache(Agency::find(auth()->user()->agency_id));
                $agency = $redisService->get('agency');
            }
            if (!$agency) {
                return null;
            }
            if ($field) {
                return $agency->$field;
            }
            return $agency;
        }
    }
}

if (!function_exists('userIdToAgency')) {
    function userIdToAgency($userId, $field = '')
    {
        if ($user = User::find($userId)) {
            if ($field == 'id') {
                return $user->agency_id;
            }
            $agency = Agency::find($user->agency_id);
            if ($field) {
                return $agency->$field;
            }
            return $agency;
        }
    }
}

if (!function_exists('agencyDomain')) {
    function agencyDomain($agency = [])
    {
        if (!$agency) {
            $agency = Agency::filterByDomain()->first();
        }
        if ($agency) {
            return $agency->domain ?? str_replace(array("http://", "https://"), "", $agency->custom_domain);
        }
        return domainName();
    }
}
if (!function_exists('agencyDomainURL')) {
    function agencyDomainURL($agency = [])
    {
        $url = hostOrigin();
        if ($agency = agency()) {
            if ($agency->has_custom_domain == true && $agency->custom_domain) {
                $url = $agency->custom_domain;
            } else {
                $url = "https://" . $agency->domain . '.' . env('HOSTING_DOMAIN_URL');
            }
        }
        return $url;
    }
}
if (!function_exists('isDevEnv')) {
    function isDevEnv()
    {
        return str_contains(hostOrigin(), '127.0.0.1') || env('APP_LOCAL_SETUP', false);
    }
}
if (!function_exists('booleanValToNum')) {
    function booleanValToNum($payload)
    {
        if (is_bool($payload)) {
            return $payload ? 1 : 0;
        } elseif (is_string($payload)) {
            return in_array(strtolower($payload), ['true', '1']) ? 1 : 0;
        }
        return $payload;
    }
}

if (!function_exists('currentSubscription')) {
    function currentSubscription($agencyID = null)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
        new \Stripe\StripeClient(env('STRIPE_SECRET'));
        $agencyID = $agencyID ? $agencyID : userAgency('id');
        $subscription = AgencySubscription::with(['plan'])->where(['agency_id' => $agencyID])->orderBy('id', 'desc')->first();
        // dd($subscription);
        return $subscription ? AgencySubscriptionResource::make($subscription)->resolve() : null;
    }
}

// if (!function_exists('nextBill')) {
//     function nextBill($priceKey, $expiresAt)
//     {
//         Stripe::setApiKey(env('STRIPE_SECRET'));
//         $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

//         /**
//          * Retrieve plan from stripe
//          */
//         $plan = $stripe->plans->retrieve($priceKey);

//         /**
//          * if plan is monthly and subscription is within 3 months of subscription
//          * change next bill amount to $1
//          */
//         $nextBillAmount = $plan->amount ? Cashier::formatAmount($plan->amount) : '';

//         if ($expiresAt) {
//             $date = Carbon::parse($expiresAt)->addDay();
//             $nextBillDate = $date->format('d M, Y');
//         }

//         return [
//             'plan' => $plan,
//             'next_bill_amount' => $nextBillAmount,
//             'next_bill_date' => $nextBillDate
//         ];
//     }
// }

if (!function_exists('roundOff')) {
    function roundOff($field = 0, $agency = null): float
    {
        //        $agencyRoundOffDiscount = $agency->agencyValues()->where("key", "round_off_discount")->first();
//        if (is_null($agency)) {
//            $agency = userAgency() ? userAgency() : agency();
//        }
        $roundOffDiscount = roundOffDiscount($agency);
        if ($roundOffDiscount == 1) {
            return round($field);
        } else {
            return (float) number_format((float) $field, 2, '.', '');
        }
    }
}


if (!function_exists('roundToDecimal')) {
    function roundToDecimal($value, $decimal = 2): float
    {
        return round($value, $decimal);
    }
}

if (!function_exists('roundOffDiscount')) {
    function roundOffDiscount($agency = null): int
    {
        if (is_null($agency)) {
            $agency = userAgency() ? userAgency() : agency();
        }
        return is_null($agency?->getValue("round_off_discount")) ? 1 : $agency->getValue("round_off_discount");
    }
}

if (!function_exists('agencySubscriptionTime')) {
    function agencySubscriptionTime()
    {
        $agency = userAgency() ?: agency();
        $createdAt = $agency->created_at;
        $currentDate = Carbon::now();
        $subscriptionDurationInMonths = $createdAt->diffInMonths($currentDate);
        return $subscriptionDurationInMonths;
    }
}



if (!function_exists('authClientUser')) {
    function authClientUser($key = '')
    {
        $authChecker = Auth::guard('client')->check();
        if (!$key) {
            return $authChecker ? Auth::guard('client')->user() : null;
        }
        if ($authChecker) {
            $user = Auth::guard('client')->user();
            if (in_array($key, ['first_name', 'last_name'])) {
                $nameExplode = explode(' ', $user->name);
                if ($key == 'first_name') {
                    return isset($nameExplode[0]) ? $nameExplode[0] : null;
                }
                if ($key == 'last_name') {
                    return isset($nameExplode[1]) ? $nameExplode[1] : (isset($nameExplode[0]) ? $nameExplode[0] : null);
                }
            }
            return $user->{$key} ?? null;
        }
        return null;
    }
}


if (!function_exists('currencyDetails')) {
    function currencyDetails($searchValue = '')
    {
        $path = public_path('js/currencies.json');
        $currencies = File::get($path);
        $currenciesCollection = collect(json_decode($currencies, true));

        if ($searchValue) {
            return $currenciesCollection->first(function ($currency) use ($searchValue) {
                return (
                    strtolower($currency['label']) === strtolower($searchValue) ||
                    strtolower($currency['symbol']) === strtolower($searchValue) ||
                    strtolower($currency['code']) === strtolower($searchValue) ||
                    str_replace(' ', '', strtolower($currency['code'] . " " . $currency['symbol'])) === str_replace(' ', '', strtolower($searchValue))
                );
            });
        }

        return $currenciesCollection;
    }
}

if (!function_exists('translation')) {
    /**
     * Retrieve translation for a specific word or all translations.
     *
     * @param string|null $word The keyword to translate (slug). If null, returns all translations.
     * @return string|array|null
     */
    function translation(?string $word = null)
    {
        $redisService = new ClientRedisService;
        $translations = $redisService->get('translations');

        // If translations are not cached, rebuild and cache them
        if (empty($translations)) {
            $translations = [];

            if ($agency = agency()) {
                $translationService = new TranslationCacheService;
                $translationService->setCache($agency);

                $agencyTranslations = Translation::with([
                    'agencyTranslations' => fn($query) => $query->where([
                        'agency_id'   => $agency->id,
                        'language_id' => $agency->language_id,
                    ])
                ])->get();

                $translations = $agencyTranslations->mapWithKeys(function ($translation) {
                    $translated = optional($translation->agencyTranslations->first())->translated_value;
                    return [$translation->slug => $translated ?? $translation->keywords];
                })->toArray();
            }

            // Fallback to default English translations if agency translations are not found
            if (empty($translations)) {
                $translations = Translation::pluck('english', 'slug')->toArray();
            }

            $redisService->set('translations', $translations);
        }

        // Return specific translation if word is given
        if ($word !== null) {
            $key = strtolower($word);
            $translated = $translations[$key] ?? null;

            // Fallback to DB lookup if not found in cached translations
            if (is_null($translated)) {
                $record = Translation::where('slug', $key)->first();
                $translated = $record?->keywords ?? $key;
            }

            return $translated;
        }

        // Return all cached translations
        return $translations;
    }
}
if (!function_exists('updatePublishedOn')) {
    function updatePublishedOn($publishedOn = '', $tripID = '')
    {
        if ($publishedOn && $tripID) {
            DB::table('trips')
                ->where('id', $tripID)
                ->update(['published_on' => $publishedOn]);
        }
    }
}

if (!function_exists('setGeoLocation')) {
    function setGeoLocation()
    {
        $ip = request()->ip();

        // fallback for localhost
        if ($ip == '127.0.0.1' || $ip == '::1') {
            $ip = '8.8.8.8'; // fallback IP for testing
        }

        $response = Http::get('https://ipwhois.app/json/' . $ip);
        if ($response->successful()) {
            $currencyInfo = null;
            $data = $response->json();
            $redisService = new ClientRedisService;

            if (isset($data['country_code'])) {
                Log::info('countryCode: ' . $data['country_code']. ' for IP: ' . $ip);
                $currencies = $redisService->get('currencies');

                if (!$currencies) {
                    $currencyCacheService = new CurrencyCacheService;
                    $currencyCacheService->updateCache('Currency');
                    $currencies = $redisService->get('currencies');
                }

                $country = Country::where('iso2', $data['country_code'])->first();

                if ($country) {
                    $currencyInfo = collect($currencies)->firstWhere('code', $country->currency);
                }
            }

            $selectedCurrencyKey = sessionID() . "-selected-currency";
            $redisService->set($selectedCurrencyKey, $currencyInfo);

            return true;
        }

        return false;
    }
}


/**
 * Format the given amount according to the agency's currency settings.
 *
 * This function retrieves the agency's currency settings and formats the given amount
 * based on the selected currency, exchange rates, and display format. If no amount is provided,
 * it returns the currency code and symbol. It also handles geolocation-based currency selection
 * if enabled in the settings.
 *
 * @param float|null $amount The amount to be formatted. If null, only the currency code and symbol are returned.
 * @return string|array The formatted currency string or array of format, formatted price and exchange rate.
 */
if (!function_exists('formatCurrency')) {
    function formatCurrency($amount = null, $amountPlaceholder = false)
    {
        $selectedCurrencyKey = sessionID()."-selected-currency";
        $agency = userAgency() ?: agency();
        $currencySetting = $agency ? $agency->currencySetting : null;

        $redisService = new ClientRedisService();
        if ($currencySetting && !$currencySetting->display_currency_switcher) {
            $redisService->delete($selectedCurrencyKey);
        }

        if ($currencySetting && $currencySetting->display_currency_switcher && $currencySetting->geolocation && blank($redisService->get($selectedCurrencyKey))) {
            setGeoLocation();
        }


        if ($currencySetting) {
            $currency = $redisService->get($selectedCurrencyKey) ?: $currencySetting->currency;
            if (!$currency) {
                $currency = $currencySetting->currency;
                $redisService->set($selectedCurrencyKey, $currency);
            }
            // Get the display format from currency settings
            $displayFormat = $currencySetting->display_format ?? '{currency_code} {currency_symbol}{amount}';
            // If amount is null, only return currency
            if ($amount === null) {
                return str_replace(
                    ['{amount}', '{currency_code}', '{currency_symbol}'],
                    ['', $currency->code ?? '', $currency->symbol ?? ''],
                    $displayFormat
                );
            }

            if ($currencySetting->currency_id != $currency->id) {
                $exchangeRates = json_decode($currencySetting->exchange_rate, true);
                // Find the exchange rate for the selected currency
                $exchangeRate = 1; // Default to 1 if no exchange rate found
                if (is_array($exchangeRates) && !empty($exchangeRates)) {
                    foreach ($exchangeRates as $rateData) {
                        if (isset($rateData['currency_id']) && $rateData['currency_id'] == $currency->id && isset($rateData['exchange_rate'])) {
                            $exchangeRate = (float)$rateData['exchange_rate'];
                            // Customize display format with position, decimal_separator, and thousand_separator
                            if (isset($rateData['position'])) {
                                switch ($rateData['position']) {
                                    case 'left':
                                        $displayFormat = '{currency_code}{currency_symbol}{amount}';
                                        break;
                                    case 'right':
                                        $displayFormat = '{amount}{currency_code}{currency_symbol}';
                                        break;
                                    case 'left-space':
                                        $displayFormat = '{currency_code}{currency_symbol} {amount}';
                                        break;
                                    case 'right-space':
                                        $displayFormat = '{amount} {currency_code}{currency_symbol}';
                                        break;
                                    default:
                                        $displayFormat = '{currency_code}{currency_symbol}{amount}';
                                }
                            }
                            $decimalSeparator = $rateData['decimal_separator'] ?? $currencySetting->decimal_separator;
                            $thousandSeparator = $rateData['thousand_separator'] ?? $currencySetting->thousand_separator;
                            break;
                        }
                    }
                }
                $amount = $amount * $exchangeRate;
            }

            $decimal = $currencySetting->display_currency_switcher && $currencySetting->decimal ? ($currencySetting->decimal) : null;

            // Apply decimal rounding if enabled
            if ($amount != null && isset($currencySetting->decimal_round) && $currencySetting->decimal_round) {
                $amount = round($amount);
                $decimal = 0;
            }

            $truncate = function($amount, $dec){
                $factor = pow(10, $dec);
                return floor($amount * $factor) / $factor;
            };

            // Format the amount with proper separators if settings exist
            if ($currencySetting->decimal_separator && $currencySetting->thousand_separator) {
                $decimalSeparator = $decimalSeparator ?? $currencySetting->decimal_separator;
                $thousandSeparator = $thousandSeparator ?? $currencySetting->thousand_separator;

                // Format the number with specified separators and decimals
                $formattedAmount = number_format(
                    (float)$truncate($amount, $decimal),
                    $decimal,
                    $decimalSeparator,
                    $thousandSeparator
                );
            } else {
                // Default formatting if no specific separators defined
                $formattedAmount = number_format((float)$truncate($amount, $decimal), 2);
            }


            // Replace placeholders in the display format and if amountPlaceholder is true return :amount
            if ($amountPlaceholder){
                $formatted = str_replace(
                    ['{amount}', '{currency_code}', '{currency_symbol}'],
                    [':amount', $currency->code ?? '', $currency->symbol ?? ''],
                    $displayFormat
                );
                return ['format' => $formatted, 'formattedAmount' => $formattedAmount, 'exchangeRate' => $exchangeRate ?? 1,
                        'decimalSeparator' => $decimalSeparator ?? '.', 'thousandSeparator' => $thousandSeparator ?? ',',
                        'decimal' => $currencySetting->display_currency_switcher && $currencySetting->decimal ? $currencySetting->decimal : null,
                        'decimalRound' => $currencySetting->decimal_round ?? false,
                ];
            } else {
                $formatted = str_replace(
                    ['{amount}', '{currency_code}', '{currency_symbol}'],
                    [$formattedAmount, $currency->code ?? '', $currency->symbol ?? ''],
                    $displayFormat
                );
            }

            return $formatted;
        }
    }
}

if (!function_exists('formatUserCurrency')) {
    /**
     * Format the given amount based on user currency settings.
     *
     * @param float $amount
     * @param string $currencyCode
     * @return string
     */
    function formatUserCurrency($amount = null)
    {
        $agency = userAgency() ?: agency();
        $currencySetting = $agency ? $agency->currencySetting : null;

        if ($currencySetting) {
            $currency = $currencySetting->currency;
            // Get the display format from currency settings
            $displayFormat = $currencySetting->display_format ?? '{currency_code} {currency_symbol}{amount}';
            // If amount is null, only return currency
            if ($amount === null) {
                return str_replace(
                    ['{amount}', '{currency_code}', '{currency_symbol}'],
                    ['', $currency->code ?? '', $currency->symbol ?? ''],
                    $displayFormat
                );
            }

            // Apply decimal rounding if enabled
            if ($amount != null) {
                if (isset($currencySetting->decimal_round) && $currencySetting->decimal_round) {
                    $amount = round($amount);
                }

                // Format the amount with proper separators if settings exist
                if ($currencySetting->decimal_separator && $currencySetting->thousand_separator) {
                    $decimalSeparator = $currencySetting->decimal_separator;
                    $thousandSeparator = $currencySetting->thousand_separator;
                    $decimal = $currencySetting->display_currency_switcher && $currencySetting->decimal ? $currencySetting->decimal : null;

                    // Format the number with specified separators and decimals
                    $formattedAmount = number_format(
                        (float)$amount,
                        $decimal,
                        $decimalSeparator,
                        $thousandSeparator
                    );
                } else {
                    // Default formatting if no specific separators defined
                    $formattedAmount = number_format((float)$amount, 2);
                }
            }

            // Replace placeholders in the display format
            $formatted = str_replace(
                ['{amount}', '{currency_code}', '{currency_symbol}'],
                [$formattedAmount, $currency->code ?? '', $currency->symbol ?? ''],
                $displayFormat
            );

            return $formatted;
        }
    }
}



if (!function_exists('googleTranslateEnabled')) {
    function googleTranslateEnabled($agencyID = null)
    {
        $agencyID = $agencyID ? $agencyID : agency('id');
        return Feature::where(['is_google_translate_enabled' => true, 'agency_id' => $agencyID])->exists();
    }
}

if (!function_exists('isSocialSharingEnabled')) {
    function isSocialSharingEnabled($agencyID = null)
    {
        $agencyID = $agencyID ? $agencyID : agency('id');
        $feature = Feature::filterByAgency()->first();
        if ($feature) {
            return $feature->is_social_sharing_enabled ? true : false;
        }
        return true;
    }
}

if (!function_exists('isJqueryEnabled')) {
    function isJqueryEnabled($agencyID = null)
    {
        $agencyID = $agencyID ? $agencyID : agency('id');
        return Feature::where(['is_jquery_enabled' => true, 'agency_id' => $agencyID])->exists();
    }
}

if (!function_exists('isCurrencySwitcherEnabled')) {
    function isCurrencySwitcherEnabled($agencyID = null)
    {
        $agencyID = $agencyID ? $agencyID : agency('id');
        return AgencyCurrencySetting::where(['display_currency_switcher' => true, 'agency_id' => $agencyID])->exists();
    }
}
if (!function_exists('breadcrumbSchemaMapper')) {
    function breadcrumbSchemaMapper($breadcrumbs = [])
    {
        return collect($breadcrumbs)
            ->values()
            ->map(function ($breadcrumb, $index) {
                $url = ($breadcrumb['url'] === null || $breadcrumb['url'] === '#')
                    ? url()->current()
                    : $breadcrumb['url'];

                return [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'item' => [
                        '@id' => $url,
                        'name' => ucfirst($breadcrumb['label'])
                    ]
                ];
            })
            ->toArray();
    }
}

if (!function_exists('breadcrumbSchemaMapper')) {
    function breadcrumbSchemaMapper($breadcrumbs = [])
    {
        return collect($breadcrumbs)
            ->values()
            ->map(function ($breadcrumb, $index) {
                $url = ($breadcrumb['url'] === null || $breadcrumb['url'] === '#')
                    ? url()->current()
                    : $breadcrumb['url'];

                return [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'item' => [
                        '@id' => $url,
                        'name' => ucfirst($breadcrumb['label'])
                    ]
                ];
            })
            ->toArray();
    }
}

if (!function_exists('getExchangeRate')) {
    function getExchangeRate()
    {
        $exchangeRate    = 1; // Default to 1 if no exchange rate is found
        $agency          = userAgency() ?: agency();
        $currencySetting = $agency ? $agency->currencySetting : null;

        if ($currencySetting) {
            $selectedCurrencyKey = sessionID()."-selected-currency";
            $redisService = new ClientRedisService();
            $currency = $redisService->get($selectedCurrencyKey) ?: $currencySetting->currency;

            if ($currencySetting->currency_id != $currency->id) {
                $exchangeRates = json_decode($currencySetting->exchange_rate, true);

                if (is_array($exchangeRates) && !empty($exchangeRates)) {
                    foreach ($exchangeRates as $rateData) {
                        if (isset($rateData['currency_id']) && $rateData['currency_id'] == $currency->id && isset($rateData['exchange_rate'])) {
                            $exchangeRate = (float) $rateData['exchange_rate'];
                            break;
                        }
                    }
                }
            }
        }

        return $exchangeRate;
    }
}

if (!function_exists('getSetting')) {
    function getSetting($settings, $index, $option = null, $default = null) {
        if (!$settings || !isset($settings[$index])) {
            return $default;
        }

        if ($option && isset($settings[$index]->options->$option)) {
            return $settings[$index]->options->$option->value;
        }

        return $settings[$index]->value ?? $default;
    }
}

if (!function_exists('mapCustomTravellerInfo')) {
    function mapCustomTravellerInfo($travellerInfo) {
        if (empty($travellerInfo['other_info'])) {
            return [];
        }

        $travellerType = $travellerInfo['other_info']['traveller_type'] ?? null;
        $agencyID = $travellerInfo['other_info']['agency_id'] ?? null;

        if (!$agencyID) {
            return [];
        }

        $traveller = array_diff_key($travellerInfo['other_info'], array_flip(['traveller_type', 'category']));
        if (empty($traveller)) {
            return [];
        }

        $travellerFields = $travellerInfo['form_info'];

        if (!$travellerFields || empty($travellerFields)) {
            return [];
        }

        $flattenedFields = [];

        foreach ($travellerFields as $group) {
            $groupLabel = isset($group['groupLabel']) && !empty($group['groupLabel']) ? $group['groupLabel'] : null;
            if (empty($group['columns'])) {
                continue;
            }
            foreach ($group['columns'] as $column) {
                if (empty($column['fields'])) {
                    continue;
                }
                foreach ($column['fields'] as $field) {
                    if (empty($field['name'])) {
                        continue;
                    }

                    $fieldValue = null;
                    $fieldName = $field['name'];

                    if (in_array($fieldName, ['firstName', 'phone', 'dob', 'email', 'nationality'])) {
                        if ($fieldName === 'firstName') {
                            $honorific = $travellerInfo['honorific'] ?? '';
                            $fullName = $travellerInfo['full_name'] ?? '';
                            $fieldValue = trim($honorific . ' ' . $fullName);
                            $field['label'] = !$groupLabel ? 'Full Name' : '';
                        } else {
                            $fieldValue = $travellerInfo[$fieldName] ?? null;
                        }
                    }

                    if (isset($traveller[$fieldName]) || $fieldValue) {
                        $fieldValue = $fieldValue ?? $traveller[$fieldName];
                        if (isset($field['type']) && $field['type'] == 'date') {
                            $fieldValue = $fieldValue ? Carbon::parse($fieldValue)->format('j M, Y') : null;
                        }
                            $flattenedFields[] = [
                                'groupLabel' => $groupLabel,
                                'label' => $field['label'] ?? null,
                                'value' => $fieldValue,
                            ];
                    }
                }
            }
        }

        return $flattenedFields;
    }
}


if (!function_exists('mapTravellerFieldInfo')) {
    function mapTravellerFieldInfo($travellerInfo) {
        $nameWithValues = [];
        // Ensure other_info exists and is an array
        if (empty($travellerInfo['other_info']) || !is_array($travellerInfo['other_info'])) {
            return null;
        }

        $otherInfo = $travellerInfo['other_info'];
        $travellerType = $otherInfo['traveller_type'] ?? null;
        $agencyID = $otherInfo['agency_id'] ?? null;

        if (!$agencyID) {
            return null;
        }

        // Remove keys that are not actual traveller fields
        $traveller = array_diff_key($otherInfo, array_flip(['traveller_type', 'category']));
        if (empty($traveller)) {
            return null;
        }

        // Fetch the correct form fields based on traveller type
        $travellerFields = $travellerInfo['form_info'];

        if (!$travellerFields || empty($travellerFields)) {
            return null;
        }

        // The issue: $nameWithValues is defined in the parent function, but inside the closure (map),
        // assigning to $nameWithValues[$fieldName] = ... only affects a local variable, not the parent scope.
        // To fix this, we need to use the 'use' keyword with '&$nameWithValues' to pass by reference.

        $mappedFields = collect($travellerFields)->map(function ($group) use ($traveller, $travellerInfo, &$nameWithValues) {
            if (empty($group['columns']) || !is_array($group['columns'])) {
                return null;
            }

            $columns = collect($group['columns'])->map(function ($column) use ($traveller, $travellerInfo, &$nameWithValues) {
                if (empty($column['fields']) || !is_array($column['fields'])) {
                    return null;
                }

                $fields = collect($column['fields'])->map(function ($field) use ($traveller, $travellerInfo, &$nameWithValues) {
                    if (empty($field['name'])) {
                        return null;
                    }

                    $fieldName = $field['name'];
                    $fieldValue = null;

                    // Special handling for common fields
                    if (in_array($fieldName, ['firstName', 'lastName', 'honorific', 'phone', 'dob', 'email', 'nationality'])) {
                        if ($fieldName === 'firstName') {
                            $fieldValue = !empty($travellerInfo['full_name']) ? explode(' ', $travellerInfo['full_name'])[0] : '';
                        } elseif ($fieldName === 'lastName') {
                            $parts = !empty($travellerInfo['full_name']) ? explode(' ', $travellerInfo['full_name']) : [];
                            $fieldValue = count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : '';
                        } else {
                            $fieldValue = $travellerInfo[$fieldName] ?? null;
                        }
                    }
                    if (isset($field['id'])) {
                        unset($field['id']);
                    }
                    if (isset($field['isImmutable'])) {
                        unset($field['isImmutable']);
                    }
                    $field['value'] = $fieldValue ?? ($traveller[$fieldName] ?? null);
                    // This now works because $nameWithValues is passed by reference
                    $nameWithValues[$fieldName] = $field['value'];
                    return $field;
                })->filter()->values()->toArray();

                return !empty($fields) ? ['fields' => $fields] : null;
            })->filter()->values()->toArray();

            return !empty($columns) ? [
                'groupLabel' => $group['groupLabel'] ?? null,
                'columns' => $columns
            ] : null;
        })->filter()->values()->toArray();
        return [
            'nameWithValues' => $otherInfo+$nameWithValues,
            'mappedFields' => $mappedFields
        ];
    }
}

if (!function_exists('sessionID')) {
    function sessionID()
    {
        return session()->getId();
    }
}

if (!function_exists('getClientCacheValue')) {
    function getClientCacheValue($key = '')
    {
        $redisService = new ClientRedisService();
        return $key ? $redisService->get($key) : null;
    }
}

if (!function_exists('getAgencyCacheValue')) {
    function getAgencyCacheValue($key = '')
    {
        $redisService = new AgencyRedisService();
        return $key ? $redisService->get($key) : null;
    }
}


if (!function_exists('editorToFAQs')) {
    function editorToFAQs($description = '')
    {
        $faq_schemas = [];
        if (empty($description)) {
            return $faq_schemas;
        }
        $decoded = json_decode($description, true);
        if (!isset($decoded['blocks']) || !is_array($decoded['blocks'])) {
            return $faq_schemas;
        }
        // Flatten all 'items' arrays from each 'faqsBlock' into a single array
        return collect($decoded['blocks'])
            ->where('type', 'faqsBlock')
            ->flatMap(function ($block) {
                return isset($block['data']['items']) && is_array($block['data']['items'])
                    ? $block['data']['items']
                    : [];
            })
            ->map(function ($faq) {
                if (!empty($faq['title']) && !empty($faq['content'])) {
                    // Remove \n and trim/strip tags from content
                    $cleanContent = str_replace("\n", ' ', strip_tags($faq['content']));
                    $cleanContent = preg_replace('/\s+/', ' ', $cleanContent); // collapse multiple spaces
                    return [
                        '@type'          => "Question",
                        'name'           => trim(strip_tags($faq['title'])),
                        'acceptedAnswer' => [
                            '@type' => "Answer",
                            'text'  => trim($cleanContent),
                        ],
                    ];
                }
                return null;
            })
            ->filter()
            ->values()
            ->toArray();
    }
}

if (!function_exists('checkEditorNodeHasValue')) {
    /**
     * Checks if the given Editor.js JSON description contains at least one non-empty block (ignoring whitespace and &nbsp;).
     *
     * @param string|array|null $description
     * @return bool
     */
    function checkEditorNodeHasValue($description = null)
    {
        if (empty($description)) {
            return false;
        }

        // Accept both JSON string and array input
        if (is_string($description)) {
            $decoded = json_decode($description, true);
        } elseif (is_array($description)) {
            $decoded = $description;
        } else {
            return false;
        }

        if (empty($decoded['blocks']) || !is_array($decoded['blocks'])) {
            return false;
        }

        // Only check the first block for non-empty content
        $block = $decoded['blocks'][0];

        if (isset($block['data']['text'])) {
            $text = $block['data']['text'];
            $plain = trim(str_replace("\xc2\xa0", '', html_entity_decode(strip_tags(str_replace('&nbsp;', '', $text)))));
            return $plain !== '';
        } elseif (isset($block['data']['items']) && is_array($block['data']['items']) && isset($block['data']['items'][0])) {
            $item = $block['data']['items'][0];
            $plain = trim(str_replace("\xc2\xa0", '', html_entity_decode(strip_tags(str_replace('&nbsp;', '', $item)))));
            return $plain !== '';
        } else {
            $data = $block['data'] ?? null;
            if (is_string($data)) {
                $plain = trim(str_replace("\xc2\xa0", '', html_entity_decode(strip_tags(str_replace('&nbsp;', '', $data)))));
                return $plain !== '';
            } elseif (is_array($data) && !empty($data)) {
                $firstValue = reset($data);
                if (is_string($firstValue)) {
                    $plain = trim(str_replace("\xc2\xa0", '', html_entity_decode(strip_tags(str_replace('&nbsp;', '', $firstValue)))));
                    return $plain !== '';
                }
            }
        }
        return false;
    }
}



if (!function_exists('editorNodeToJson')) {
    /**
     * Converts the given Editor.js JSON description to an array of blocks with type and data, or null if invalid.
     *
     * @param string|array|null $description
     * @return array|null
     */
    function editorNodeToJson($description = null)
    {
        if (empty($description)) {
            return null;
        }

        // Accept both JSON string and array input
        if (is_string($description)) {
            $decoded = json_decode($description);
        } elseif (is_array($description)) {
            $decoded = (object)$description;
        } else {
            return null;
        }

        if ($decoded && isset($decoded->blocks) && is_array($decoded->blocks)) {
            return array_map(function($block) {
                return [
                    'type' => $block->type ?? null,
                    'data' => $block->data ?? null
                ];
            }, $decoded->blocks);
        }
        return null;
    }
}




if (!function_exists('editorNodeListToJson')) {
    /**
     * Converts the given Editor.js JSON description to an array or object, or null if invalid.
     *
     * @param string|array|object|null $description
     * @return array|object|null
     */
    function editorNodeListToJson($description = null)
    {
        if (empty($description)) {
            return null;
        }

        // If string, try to decode JSON
        if (is_string($description)) {
            $decoded = json_decode($description, true);

            // Ensure $decoded is an array and has 'blocks' as a non-empty array
            if (
                is_array($decoded) &&
                isset($decoded['blocks']) &&
                is_array($decoded['blocks'])
            ) {
                $blocks = collect($decoded['blocks'])->map(function ($block) {
                    return [
                        'type' => $block['type'] ?? null,
                        'data' => $block['data'] ?? null
                    ];
                });
                return $blocks;
            }

            return null;
        }

        return null;
    }
}
