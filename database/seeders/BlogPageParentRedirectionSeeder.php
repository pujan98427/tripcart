<?php

namespace Database\Seeders;

use App\Models\BlogPage;
use App\Models\Agency;
use App\Models\FeatureRedirection;
use App\Services\BlogPage\PageService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;

class BlogPageParentRedirectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $a = FeatureRedirection::where('id', '>', 1192)->get();
        foreach($a as $aa)
        {
            $aa->delete();
        }        
        // return;
        $pages = BlogPage::whereNotNull('parent_id')->get();
        foreach ($pages as $page) {
            $parentSlug = PageService::getSlugFromParents($page);
            if($page->parent_id){
                $oldParentSlug = $page->parent->slug;
                if($oldParentSlug !== $parentSlug){
                    \Log::info("Diff parent: " . $page->slug . ' - ' . $parentSlug . ' - ' . $oldParentSlug);
                    $agency = Agency::with(['feature', 'feature.redirections'])->find($page->agency_id);
                    $fromUrl = $this->getFullUrl($agency, $page->slug, $oldParentSlug);
                    $toUrl = $this->getFullUrl($agency, $page->slug, $parentSlug);
                    $redirection = $this->buildRedirection($fromUrl, $toUrl);
                    $this->handleRedirectionCreation($redirection, $agency);
                } else if($oldParentSlug && $parentSlug &&$oldParentSlug === $parentSlug){
                    \Log::info("Same Parent: " . $page->slug . ' - ' . $parentSlug . ' - ' . $oldParentSlug);
                    $agency = Agency::with(['feature', 'feature.redirections'])->find($page->agency_id);
                    $fromUrl = $this->getFullUrl($agency, $page->slug);
                    $toUrl = $this->getFullUrl($agency, $page->slug, $parentSlug);
                    $redirection = $this->buildRedirection($fromUrl, $toUrl);
                    $this->handleRedirectionCreation($redirection, $agency);
                }
            }
        }
    }

    /**
     * Helper Functions similar work as BulkImportRedirectionService
     */

    public function handleRedirectionCreation($redirection, $agency = null)
    {
        $agency = $agency;
        $feature = $agency->feature;
        if (!$feature) {
            Log::error("Blog Page Seeder:: Feature not found for the agency.");
            return;
        }
        // Validate the redirection with the rules
        $validatedRedirection = $this->validateAllRedirections([$redirection], $agency);

        // Checking if an existing redirection with same from or to url exists
        if (count($validatedRedirection['errorIndex']) > 0) {
            $existingRedirection = $feature->redirections()->where('from', $redirection['from'])->orWhere('from', $redirection['to'])->get();
            if (count($existingRedirection) > 0) {
                foreach ($existingRedirection as $existedRedirection) {
                    $existedRedirection->delete();
                }
            }
        }

        if ($redirection['from'] === $redirection['to']) {
            return;
        }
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
     
    private function getFullUrl($agency, $slug, $parentSlug = null)
    {
        $domain = $this->getDomain($agency);
        if($parentSlug){
            return $domain . '/' . $parentSlug . '/' . $slug . '/';
        }
        return $domain . '/' . $slug . '/';
    }

    private function getDomain($agency)
    {
        if($agency->has_custom_domain) {
            return $agency->custom_domain;
        }

        return "http://" . $agency->domain . '.' . env('HOSTING_DOMAIN_URL');
    }

    private function buildRedirection(string $from, string $to): array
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

    public function validateSingleRedirection(array $redirection): bool
    {
        $rules = [
            'from' => [
                'required',
                'url',
                'max:150',
                function ($attribute, $value, $fail) {
                    if (substr_count($value, '//') > 1) {
                        $fail('The url must not contain more than one //');
                    }
                }
            ],
            'to' => [
                'required',
                'url',
                'max:150',
                function ($attribute, $value, $fail) {
                    if (substr_count($value, '//') > 1) {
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
    

    public function validateAllRedirections($redirections, $agency = null): array
    {
        $errorIndex = [];
        $agency = $agency;
        $feature = $agency->feature;
        $allFromUrls = [];
        $allToUrls = [];
        if ($feature) {
            $allFromUrls = $feature->redirections()->pluck('from')->toArray();
            $allToUrls = $feature->redirections()->pluck('to')->toArray();
        }
        foreach ($redirections as $index => $redirection) {
            $fromUrl = parse_url($redirection['from'])['host'] ?? null;

            if (!$fromUrl) {
                $errorIndex[] = $index;
                continue;
            }
            $areRedirectionUrlsValid = $this->validateSingleRedirection($redirection, $agency, $allFromUrls, $allToUrls);

            if (!$areRedirectionUrlsValid) {
                $errorIndex[] = $index;
                continue;
            }

            // Avoid the infinite loop and duplicate redirections
            $additionalUrlValidation = !in_array($redirection['from'], $allFromUrls) && ($redirection['from'] !== $redirection['to']) && !in_array($redirection['to'], $allFromUrls) && !in_array($redirection['from'], $allToUrls);

            if (!$additionalUrlValidation) {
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
}
