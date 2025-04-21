<?php

namespace App\Http\Controllers;

use App\Http\Requests\CookieConsentRequest;
use App\Models\BlogPage;
use App\Models\CookieConsent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CookieConsentController extends Controller
{
     /**
     * Get cookie consent settings for the agency
     */
    public function index(Request $request)
    {
        $agencyId=userAgency('id');
        $cookieConsent = CookieConsent::where('agency_id', $agencyId)
            ->with('page')
            ->first();
            if (!$cookieConsent) {
                // Create default cookie consent settings
                $cookieConsent = CookieConsent::create([
                    'agency_id' => $agencyId,
                    'consent_message' => 'We use cookies to ensure that we give you the best experience on our website.',
                    'button_label' => 'Got It',
                    'blog_page_id' => null
                ]);
                
                $cookieConsent->load('page');
            }
            return response()->json($cookieConsent);
    }

    /**
     * Store cookie consent settings
     */
    public function store(CookieConsentRequest $request)
    {
        try {
            $validated = $request->validated();
        
            $agencyId = userAgency('id');
            $existingConsent = CookieConsent::where('agency_id', $agencyId)->first(); 
            
            if ($existingConsent) {
                $existingConsent->update($validated);
                $existingConsent->load('page');
                return response()->json($existingConsent);
            }
            $blogPage = BlogPage::where('slug', $validated['blog_page_id'])->first();
            $cookieConsent = CookieConsent::create([
                'agency_id' => $agencyId,
                'consent_message' => $validated['consent_message'],
                'blog_page_id' => $blogPage && $blogPage->id ? $blogPage->id : null,
                'button_label' => $validated['button_label']
            ]);
            
            $cookieConsent->load('page');
            return response()->json($cookieConsent, 201);
        } catch (\Exception $e) {
            \Log::error('Cookie Consent Error: ' . $e->getMessage()); // Add logging
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

   /**
     * Update cookie consent settings
     */
    public function update(CookieConsentRequest $request, $id)
    {
        try {
            $validated = $request->validated();
    
            $cookieConsent = CookieConsent::where('agency_id', userAgency('id'))
                ->where('id', $id)
                ->firstOrFail();
            $blogPage = BlogPage::where('agency_id', userAgency('id'))->where('slug', $validated['blog_page_id'])->first();
            $cookieConsent->update([
                'consent_message' => $validated['consent_message'],
                'blog_page_id' => $blogPage && $blogPage->id ? $blogPage->id : null,
                'button_label' => $validated['button_label']
            ]);
            $cookieConsent->load('page');
    
            return response()->json($cookieConsent);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

      /**
     * Get metadata for creating cookie consent
     */
    public function getCreateMeta()
    {
        $pages = BlogPage::query()->filterByUserAgency()->get(['title', 'slug']);

        return response()->json([
            'pages' => $pages
        ]);
    }

  
}
