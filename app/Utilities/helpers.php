<?php

use App\Http\Resources\AgencySubscriptionResource;
use App\Models\Agency;
use App\Models\AgencySubscription;
use App\Models\GatewayMethod;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Cashier\Cashier;
use Stripe\Stripe;
use Illuminate\Support\Facades\Crypt;

if (!function_exists('encode')) {
    function encode($data='')
    {
        // Remove special characters and symbols from $data
        $data = preg_replace('/[^\p{L}\p{N}\s]/u', '', $data);
        $data = $data ? $data : strtotime('now');  // If $data is empty, use current timestamp
        $key = hash('sha256', 'tripcart', true);   // Generate a 256-bit key using SHA-256
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));  // Generate an initialization vector (IV)
        $encrypted = openssl_encrypt($data, 'aes-256-cbc', $key, 0, $iv);  // Encrypt data using AES-256-CBC
        $encoded_data = base64_encode($encrypted . '::' . $iv);  // Base64 encode encrypted data and IV
        // Remove '=' characters from base64 encoding (if any)
        $encoded_data = rtrim($encoded_data, '=');
        // Replace '/' with '_' and '+' with '-'
        $encoded_data = str_replace('/', '_', $encoded_data);
        $encoded_data = str_replace('+', '-', $encoded_data);
        return $encoded_data;  // Return the encoded and sanitized data
    }
}


if (!function_exists('decode')) {
    function decode($data='')
    {
        // Replace '_' with '/' and '-' with '+'
        $data = str_replace('_', '/', $data);
        $data = str_replace('-', '+', $data);
        // Add '=' padding if necessary for base64 decoding
        $padding = strlen($data) % 4;
        if ($padding) {
            $data .= str_repeat('=', 4 - $padding);
        }
        $decoded_data = base64_decode($data);  // Decode the base64 encoded input data
        if ($decoded_data === false) {
            return '';  // Return empty string if decoding fails
        }
        list($encrypted_data, $iv) = explode('::', $decoded_data, 2);  // Split the data into encrypted data and IV
        $key = hash('sha256', 'tripcart', true);   // Generate the same key using SHA-256
        $decrypted = openssl_decrypt($encrypted_data, 'aes-256-cbc', $key, 0, $iv);  // Decrypt using AES-256-CBC
        // Remove special characters and symbols from decrypted data
        $decrypted = preg_replace('/[^\p{L}\p{N}\s]/u', '', $decrypted);
        return $decrypted;  // Return the decrypted data
    }
}



if (!function_exists('storageOrigin')) {
    function storageOrigin($origin = 'default', $userID = '')
    {
        $userID    = $userID ?: auth()->id();
        $cacheName = "storageOrigin-$userID-$origin";
        if (Cache::has($cacheName)) {
            return Cache::get($cacheName);
        } else {
            return Cache::remember($cacheName, 60 * 60 * 24, function () use ($userID, $origin) {
                if ($userID) {
                    $agencyID = User::find($userID)->agency_id;
                } else {
                    $agencyID = agency('id');
                }
                return base64_encode("agency$agencyID")."/".base64_encode("user$userID$origin");
            });
        }
//        if($user = User::find($userID)){
//            $agencyID = $user->agency_id;
//        }else{
//            $agencyID = agency('id');
//        }
//        return "agency-$agencyID/user-$userID-$origin";
    }
}

if (!function_exists('userAgencyUsages')) {
    function userAgencyUsages($userID = '')
    {
        $userID = $userID ? $userID : auth()->id();
        if ($user = User::find($userID)) {
            $agencyID = $user->agency_id;
        } else {
            $agencyID = agency('id');
        }
        $rootDirectory = "public/agency-{$agencyID}";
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
        return count($domaineExploded) === 3 ? $domaineExploded[0] : domain();
    }
}
if (!function_exists('isDomain')) {
    function isDomain()
    {
        return count(explode('.', domain())) === 3;
    }
}

if (!function_exists('agency')) {
    function agency($field = '')
    {
        if (!app()->runningInConsole()) {
            $agency = Cache::remember("agency_" . domainName(), null, function () use ($field) {
                if (isDevEnv()) {
                    $agency = Agency::first();
                } else {
                    $agency = Agency::filterByDomain()->first();
                }
                return $agency;
            });

            if (!$agency) {
                return [];
            }
            if ($field) {
                return $agency->$field;
            }
            return $agency;
        }
    }
}

if (!function_exists('agencyPaymentMethods')) {
    function agencyPaymentMethods()
    {
        if ($methodSlugs = optional(agency()->defaultGatewayMethodConset)->gateway_methods) {
            return GatewayMethod::whereIn('slug', $methodSlugs)->where('is_active', true)->orderBy('sort_order')->get(['name', 'slug', 'icon']);
        }
        return [];
    }
}

if (!function_exists('userAgency')) {
    function userAgency($field = '')
    {
        if (auth()->check()) {
            if ($field == 'id') {
                return auth()->user()->agency_id;
            }
            $agency = Agency::find(auth()->user()->agency_id);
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
        return str_contains(hostOrigin(), '127.');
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
    function currentSubscription()
    {
        $subscription = AgencySubscription::with(['plan'])->where(['agency_id' => userAgency('id')])->latest()->first();
        return $subscription ? AgencySubscriptionResource::make($subscription) : [];
    }
}


if (!function_exists('nextBill')) {
    function nextBill($currentDate, $stripe_string, $priceKey, $nextTime = false)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
        if (str_ends_with($stripe_string, 'monthly')) {
            $ends_at          = $currentDate->copy()->endOfMonth();
            $totalBillingDays = $ends_at->day;
            $billingDays      = $totalBillingDays - $currentDate->day;
        } else if (str_ends_with($stripe_string, 'annual')) {
            $ends_at          = $currentDate->copy()->endOfYear();
            $totalBillingDays = $ends_at->dayOfYear;
            $billingDays      = $totalBillingDays - $currentDate->dayOfYear;
        }
        if ($nextTime) {
            $billingDays = ++$billingDays;
        }
        $plan      = $stripe->plans->retrieve($priceKey);
        $billPrice = $plan->amount;

        $dailyRate      = $billPrice / $totalBillingDays;
        $proratedAmount = round($dailyRate * $billingDays);
        return [
            'next_bill_date'            => $currentDate->format('j F, Y'),
            'next_bill_prorated_amount' => $proratedAmount,
            'next_bill_amount'          => Cashier::formatAmount($proratedAmount),
            'ends_at'                   => $ends_at
        ];
    }
}
