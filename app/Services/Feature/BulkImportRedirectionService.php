<?php

namespace App\Services\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class BulkImportRedirectionService
{
    // Parse CSV file and return an array of redirections
    public static function parseCsv(UploadedFile $file): array
    {
        $data = [];
        $handle = fopen($file->getPathname(), "r");
        if ($handle !== false) {
            $header = fgetcsv($handle); // Read the first row as header
            foreach($header as $headValue){
                if (in_array($headValue, ['from', 'to'])) { // Ensure valid CSV format
                    while (($row = fgetcsv($handle)) !== false) {
                        if(count($row) >= 2){
                            $data[] = [
                                'from' => !str_ends_with($row[0], '/') ? $row[0] . '/' : $row[0],
                                'to' => !str_ends_with($row[1], '/') ? $row[1] . '/' : $row[1],
                            'type' => [
                                'name'=> "301 - Permanent Redirect",
                                'value'=> "301" 
                                ]
                            ];
                        }
                    }
                }
            }
            fclose($handle);
        }

        return $data;
    }

    // Validate a single redirection
    public static function validateSingleRedirection(array $redirection): bool
    {
        $rules = [
            'from' => [
                'required',
                'url',
                'max:150',
                function ($attribute, $value, $fail) {
                    if(substr_count($value, '//') > 1){
                        $fail('The url must not contain more than one //');
                    }
                }
            ],
            'to' => [
                'required',
                'url',
                'max:150',
                function ($attribute, $value, $fail) {
                    if(substr_count($value, '//') > 1){
                        $fail('The url must not contain more than one //');
                    }
                }
            ],
        ];

        // Run validation
        $validator = Validator::make($redirection, $rules);

        // Return true if validation passes, otherwise false
        return !$validator->fails();
    }
    
    // Validate all redirections as required
    public static function validateAllRedirections($redirections) : array
    {
        $errorIndex = [];
        $agency = userAgency();
        $feature = $agency->feature;
        $allFromUrls = [];
        $allToUrls = [];
        if($feature){
            $allFromUrls = $feature->redirections()->pluck('from')->toArray();
            $allToUrls = $feature->redirections()->pluck('to')->toArray();
        }
        foreach ($redirections as $index => $redirection) {
            $fromUrl = parse_url($redirection['from'])['host'] ?? null;

            if(!$fromUrl){
                $errorIndex[] = $index;
                continue;
            }
            $areRedirectionUrlsValid = self::validateSingleRedirection($redirection, $agency, $allFromUrls, $allToUrls);

            if(!$areRedirectionUrlsValid){
                $errorIndex[] = $index;
                continue;
            }

            // Avoid the infinite loop and duplicate redirections
            $additionalUrlValidation = !in_array($redirection['from'], $allFromUrls) && ($redirection['from'] !== $redirection['to']) && !in_array($redirection['to'], $allFromUrls) && !in_array($redirection['from'], $allToUrls);

            if(!$additionalUrlValidation){
                $errorIndex[] = $index;
                continue;
            }

            // To ensure the redirection's from url is the same as the agency's domain
            $userCustomDomain = $agency->has_custom_domain ? $agency->custom_domain : null;
            if ($userCustomDomain) {
                $expectedUrl = parse_url($redirection['from'])['scheme'] . '://' . $fromUrl;
                if ($expectedUrl !== $userCustomDomain) {
                    $errorIndex[] = $index;
                }
            } else {
                $hostParts = explode('.', $fromUrl);
                if ($hostParts[0] !== $agency->domain) {
                    $errorIndex[] = $index;
                }
            }
            $allFromUrls[] = $redirection['from'];
            $allToUrls[] = $redirection['to'];
        }
        return [
            'errorIndex' => $errorIndex,
            'redirections' => $redirections
        ];
    }

    private static function getFullUrl($seoSlug, $slug)
    {
        if($seoSlug){
            return userDomain() . '/' . $seoSlug . '/' . $slug . '/';
        }else {
            return userDomain() . '/' . $slug . '/';
        }
    }
    

    public static function addNewRedirection($oldSlug, $newSlug, $seoSlug = null) 
    {
        // Get the formatted url for redirection
        $oldUrl = self::getFullUrl($seoSlug, $oldSlug);
        $newUrl = self::getFullUrl($seoSlug, $newSlug);

        // Create the redirection array
        $redirection = self::buildRedirection($oldUrl, $newUrl);

        // Create the redirection
        self::handleRedirectionCreation($redirection);
    }

    // Remove this if the other function is working
    public static function addRedirectionForParentOrSlugChangeOld($oldSlug, $newSlug, $newParentSlug, $isParentChanged = true, $oldParentSlug = null)
    {
        // If the parent is changed, and there was an old parent, set oldUrl using oldParentSlug
        $oldUrl = self::getFullUrl($oldParentSlug, $oldSlug);
        $newUrl = self::getFullUrl($isParentChanged ? $newParentSlug : null, $newSlug);

        self::handleRedirectionCreation(self::buildRedirection($oldUrl, $newUrl));

        // Check if any redirection with just slug update exists, then update the redirection urls
        $tempToUrl = self::getFullUrl(null, $newSlug);
        if ($tempToUrl !== $newUrl) {
            self::handleRedirectionCreation(self::buildRedirection($tempToUrl, $newUrl));
        }
    }

    public static function addRedirectionForParentOrSlugChange($oldFullPath, $newFullPath)
    {
        self::handleRedirectionCreation(self::buildRedirection(self::getFullUrl(null, $oldFullPath), self::getFullUrl(null, $newFullPath)));

        // Also redirect from slug-only URL to full new path if needed
        $tempToUrl = '/' . trim($newFullPath, '/');
        if ($tempToUrl !== '/' . trim($newFullPath, '/')) {
            self::handleRedirectionCreation(self::buildRedirection(self::getFullUrl(null, $tempToUrl), self::getFullUrl(null, $newFullPath)));
        }
    }

    public static function addRedirectionForNewHost($oldHost, $newHost)
    {
        $agency = userAgency();
        $feature = $agency->feature;
        if (!$feature) {
            Log::error("BulkImportRedirectionService :: Feature not found for the agency.");
            return;
        }
        $oldHostRedirections = $feature->redirections()
            ->where('agency_id', $agency->id)
            ->where(function($query) use ($oldHost) {
                $query->where('from', 'like', '%' . "/$oldHost/" . '%')
                      ->orWhere('to', 'like', '%' . "/$oldHost/" . '%');
            })->get();
        foreach($oldHostRedirections as $redirection){
            $toUrl = $redirection['to'];
            $newToUrl = null;
            if ($toUrl && str_contains($toUrl, $oldHost)) {
                $newToUrl = str_replace("/$oldHost/", "/$newHost/", $toUrl);
                
                // Remove repetitive slugs in the path, e.g., nepal/nepal/ktm -> nepal/ktm
                $parsedUrl = parse_url($newToUrl);
                $path = $parsedUrl['path'] ?? '';
                $segments = preg_split('~/+~', trim($path, '/'));

                $filtered = [];
                foreach ($segments as $segment) {
                    if (end($filtered) !== $segment) {
                        $filtered[] = $segment;
                    }
                }

                $cleanPath = implode('/', $filtered);

                // Reconstruct full URL
                $scheme = $parsedUrl['scheme'] ?? 'http';
                $host = $parsedUrl['host'] ?? '';
                $newToUrl = "$scheme://$host/$cleanPath/";
                // $newToUrl = $finalUrl;
            }

            if($newToUrl && $newToUrl !== $toUrl){
                // $feature->redirections()->create([
                //     'agency_id' => $agency->id,
                //     'feature_id' => $feature->id,
                //     'from' => $toUrl,
                //     'to' => $newToUrl,
                //     'type' => json_encode([
                //         'name' => "301 - Permanent Redirect",
                //         'value' => "301" 
                //     ]),
                // ]);
                self::handleRedirectionCreation(self::buildRedirection($toUrl, $newToUrl));
                
            }
        }
    }

    /**
     * Helper Functions
     */
    private static function buildRedirection(string $from, string $to): array
    {
        return [
            'from' => $from,
            'to' => $to,
            'type' => [
                'name' => "301 - Permanent Redirect",
                'value' => "301"
            ]
        ];
    }
    
    /**
     * This function handles the redirection creation.
     * It validates the redirection, removes conflicting redirections, and creates a new redirection.
     * @param array $redirection
     * @return void
     */
    public static function handleRedirectionCreation($redirection)
    {
        $agency = userAgency();
        $feature = $agency->feature;
        if (!$feature) {
            Log::error("BulkImportRedirectionService:: Feature not found for the agency.");
            return;
        }
        // Validate the redirection with the rules
        $validatedRedirection = self::validateAllRedirections([$redirection]);

        // Checking if an existing redirection with same from or to url exists
        if (count($validatedRedirection['errorIndex']) > 0) {
            $existingRedirection = $feature->redirections()->where('from', $redirection['from'])->orWhere('from', $redirection['to'])->get();
            if (count($existingRedirection) > 0) {
                foreach ($existingRedirection as $existedRedirection) {
                    $existedRedirection->delete();
                }
            }
        }

        \Log::info($redirection['from'] . ' - ' . $redirection['to']);
        if($redirection['from'] === $redirection['to']){
            return;
        }
        // return;
        // Create the redirection
        $feature->redirections()->create([
            'agency_id' => $agency->id,
            'feature_id' => $feature->id,
            'from' => $redirection['from'],
            'to' => $redirection['to'],
            'type' => json_encode([
                'name' => $redirection['type']['name'],
                'value' => $redirection['type']['value'],
            ]),
        ]);
    }
}
