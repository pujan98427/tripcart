@php
    $agency = agency();
@endphp

@if($agency)
    @php
        $currency_code = isset($currency_code) ? $currency_code : "";
        $countryCode = isset($agency->countryDetails) ? $agency->countryDetails->iso2 : "";
        $siteName = $creator = $agency ? $agency->title : env("APP_NAME", "Tripcart");
        $generator = env("APP_NAME", "Tripcart");
        // Determine robots meta tag
        $robots = "";
        $isRedirected = str_contains(request()->headers->get('referer'), 'author') && \Route::currentRouteName()=="agency.home";
        if($isRedirected){
            $robots = "noindex, nofollow";
        }else{
            if (isset($seoMataHeaders)) {
                $robots .= issetVal($seoMataHeaders, "index") == true ? "index, " : "";
                $robots .= issetVal($seoMataHeaders, "no_index") == true ? "noindex, " : "";
                $robots .= issetVal($seoMataHeaders, "no_follow") == true ? "nofollow, " : "";
                $robots .= issetVal($seoMataHeaders, "no_image_index") == true ? "noimageindex, " : "";
                $robots .= issetVal($seoMataHeaders, "no_archive") == true ? "noarchive, " : "";
                $robots .= issetVal($seoMataHeaders, "no_snippet") == true ? "nosnippet" : "";
                $robots = rtrim($robots, ", ");
            } else {
                $robots = "follow, index";
            }
            if ($robots == "index" || $robots == "noindex") {
                $robots = "follow, $robots";
            }
        }
        // SEO meta tags
        $type = issetVal($seoMataHeaders["type"] ?? "Trip");
        $section_title = $section_title ?? "";
        $title = str_replace("{site_name}", $agency->title, issetVal(isset($seoMataHeaders["title"]) && $seoMataHeaders["title"] ? $seoMataHeaders["title"] : $section_title));
        $nitroVerify = issetVal($seoMataHeaders["nitro_verify"] ?? "");
        $description = issetVal($seoMataHeaders["description"] ?? "");
        $keywords = issetVal($seoMataHeaders["keywords"] ?? $title);
        $canonical_url = issetVal($seoMataHeaders["canonical_url"] ?? url()->current()) . "/";
        $published_time = issetVal($seoMataHeaders["published_time"] ?? "");
        $updated_time = issetVal($seoMataHeaders["updated_time"] ?? "");
        $modified_time = issetVal($seoMataHeaders["modified_time"] ?? "");

        // Facebook Open Graph meta tags
        $ogTitle = "";
        $ogDescription = "";
        $ogImage = "";
        $ogImageTitle = "";
        $ogImageAlt = "";
        $ogImageType = "";
        $ogImageWidth = "";
        $ogImageHeight = "";

        // Twitter meta tags
        $twitterTitle = "";
        $twitterDescription = "";
        $twitterCard = "summary_large_image";
        $twitterImage = "";
        $twitterImageTitle = "";
        $twitterImageAlt = "";
        $twitterImageType = "";
        $twitterImageWidth = "";
        $twitterImageHeight = "";

        if (issetVal($seoMataHeaders["socialMetaHeaders"] ?? "")) {
            foreach ($seoMataHeaders["socialMetaHeaders"] as $key => $social) {
                if ($social["type"]->value == "facebook") {
                    $ogTitle = $social["title"];
                    $ogDescription = $social["description"];
                    if (issetVal($social["galleries"]) && count($social["galleries"]) > 0) {
                        $ogImage = $social["galleries"][0]["image"];
                        $ogImageTitle = ucwords(str_replace(["-", "_"], " ", $social["galleries"][0]["title"]));
                        $ogImageAlt = ucwords(str_replace(["-", "_"], " ", $social["galleries"][0]["alt_text"]));
                        $ogImageType = pathinfo($ogImage, PATHINFO_EXTENSION);
                        $ogImageWidth = $social["galleries"][0]["width"];
                        $ogImageHeight = $social["galleries"][0]["height"];
                    }
                } elseif ($social["type"]->value == "twitter") {
                    $twitterTitle = $social["title"];
                    $twitterDescription = $social["description"];
                    if (issetVal($social["galleries"]) && count($social["galleries"]) > 0) {
                        $twitterImage = $social["galleries"][0]["image"];
                        $twitterImageTitle = ucwords(str_replace(["-", "_"], " ", $social["galleries"][0]["title"]));
                        $twitterImageAlt = ucwords(str_replace(["-", "_"], " ", $social["galleries"][0]["alt_text"]));
                        $twitterImageType = pathinfo($twitterImage, PATHINFO_EXTENSION);
                        $twitterImageWidth = $social["galleries"][0]["width"];
                        $twitterImageHeight = $social["galleries"][0]["height"];
                    }
                }
            }
        }
        $ogTitle = str_replace("{site_name}", $agency->title, $ogTitle ? $ogTitle : $title);
        $ogDescription = $ogDescription ? $ogDescription : $description;
        $twitterTitle = str_replace("{site_name}", $agency->title, $twitterTitle ? $twitterTitle : $title);
        $twitterDescription = $twitterDescription ? $twitterDescription : $description;
        $layoutSettings = layoutSettings();
        $icon = asset("images/favicon.ico");
        $logo = asset("images/tripCartLogoMain.svg");
        $contact_telephone = $contact_email = "";
        $siteTitle = $siteName;
        if ($layoutSettings) {
            if (
                $siteFavicon = collect($layoutSettings)
                    ->where("slug", "site_favicon")
                    ->first()
            ) {
                $icon = $siteFavicon["options"]["path"];
            }
            if (
                $siteLogo = collect($layoutSettings)
                    ->where("slug", "site_logo")
                    ->first()
            ) {
                $logo = $siteLogo["options"]["path"];
            }
            if (
                $siteTitleLayout = collect($layoutSettings)
                    ->where("slug", "site_title")
                    ->first()
            ) {
                $siteTitle = $siteTitleLayout["options"];
            }
            if (
                $contactInformation = collect($layoutSettings)
                    ->where("slug", "contact_information")
                    ->first()
            ) {
                if ($contactInformation["options"]) {
                    foreach ($contactInformation["options"] as $key => $contactInfo) {
                        if ($contactInfo["slug"] == "site_phone") {
                            $contact_telephone = $contactInfo["value"];
                        }
                        if ($contactInfo["slug"] == "site_email") {
                            $contact_email = $contactInfo["value"];
                        }
                    }
                }
            }
        }
        $contact_telephone = $contact_telephone ?? trim("$agency->phone_code $agency->phone_number");
        $icon = $icon ? $icon : asset("images/favicon.ico");
        $logo = $logo ?: asset("images/tripCartLogoMain.svg");
        $logoWidth = 100;
        $logoHeight = 100;

        if (file_exists(public_path($logo))) {
            [$logoWidth, $logoHeight] = getimagesize($logo);
        }
        $tripEndDate = null;
        if (isset($dates) && is_array($dates) && count($dates)) {
            $dateIndex = count($dates) - 1;
            $nestedIndex = count($dates[$dateIndex]) - 1;
            $endDateValue = $dates[$dateIndex][$nestedIndex]["end"]["date"] ?? null;
            if ($endDateValue) {
                try {
                    $date = new DateTime($endDateValue);
                    $tripEndDate = $date->format("Y-m-d");
                } catch (Exception $e) {
                }
            }
        }
        $paymentGateways = acceptedPaymentGateways() ?? "";
        $paymentGateways = $paymentGateways ? $paymentGateways->map(fn ($item) => $item->payment_label)->implode(", ") : "";
        $priceRange = agencyPriceRange();

        $appUrl = str_replace(["http://", "https://"], "", env("APP_URL"));
        $siteUrl = str_replace(["http://", "https://"], "", hostOrigin());
        $logo = str_replace($appUrl, $siteUrl, $logo);
    @endphp

    @if (request()->route()->getName() === "trip.detail")
        @php
            $tripName = $trip["name"] ?? ($trip["title"] ?? "");
            $tripExcerpt = $trip["excerpt"] ?? ($description ?? "");

            $galleryImages =
                isset($galleries) && count($galleries) > 0
                    ? collect($galleries)
                        ->pluck("image")
                        ->toArray()
                    : [$logo];
            $slideGalleryImages =
                isset($slide_galleries) && count($slide_galleries) > 0
                    ? collect($slide_galleries)
                        ->pluck("image")
                        ->toArray()
                    : [$logo];
            $itineraryImages =
                isset($itineraries) && count($itineraries) > 0
                    ? collect(
                        flatten(
                            collect($itineraries)
                                ->pluck("images")
                                ->toArray(),
                        ),
                    )
                        ->pluck("image")
                        ->toArray()
                    : [$logo];
            if ($galleryImages || $slideGalleryImages || $itineraryImages) {
                $galleryImages = array_merge($galleryImages, $slideGalleryImages, $itineraryImages);
                $galleryImages = array_unique($galleryImages);
            }

            $priceValidUntil = null;
            if (isset($dates) && is_array($dates) && count($dates) > 0) {
                $lastDates = last($dates); // Get the last element of $dates

                if (is_array($lastDates) && count($lastDates) > 0) {
                    $lastSubArray = last($lastDates); // Get the last element of the sub-array
                    $endDate = data_get($lastSubArray, "end.date"); // Use data_get() for safe retrieval

                    if ($endDate) {
                        $priceValidUntil = date("Y-m-d", strtotime($endDate));
                    }
                }
            }

            $itineraryItems =
                isset($itineraries) && count($itineraries) > 0
                    ? collect($itineraries)
                        ->map(function ($day, $index) {
                            return [
                                "@type" => "ListItem",
                                "position" => $index + 1,
                                "item" => [
                                    "@type" => "TouristAttraction",
                                    "name" => $day["title"],
                                    "description" => strip_tags(json_decode($day["description"], true)["blocks"][0]["data"]["text"] ?? ""),
                                ],
                            ];
                        })
                        ->values()
                    : [];
        @endphp

        <script type="application/ld+json">
            {
                "@context": "https://schema.org/",
                "@type": "Product",
                "name": "{{ $tripName }}",
                "image": @json($galleryImages),
                "description": "{{ $tripExcerpt }}",
                "brand": {
                    "@type": "Brand",
                    "name": "{{ $tripName }}"
                },
                @if(isset($review_count))
                "aggregateRating": {
                    "@type": "AggregateRating",
                    "ratingValue": "{{ $rating_value }}",
                    "bestRating": "{{ $best_rating }}",
                    "worstRating": "{{ $worst_rating }}",
                    "reviewCount": "{{ $review_count }}"
                },
                @endif
                "offers": {
                    "@type": "Offer",
                    "url": "{{ trailSlash(secureURL($canonical_url)) }}",
                    "priceCurrency": "{{ $currency_code }}",
                    "price": "{{ $pricing['discount_price'] ?? '0.00' }}",
                    "priceValidUntil": "{{ $priceValidUntil }}",
                    "availability": "https://schema.org/InStock",
                    "shippingDetails": {
                        "@type": "OfferShippingDetails",
                        "shippingRate": {
                            "@type": "MonetaryAmount",
                            "currency": "{{ $currency_code }}",
                            "value": "{{ $pricing['discount_price'] ?? '0.00' }}"
                        }
                    },
                    "hasMerchantReturnPolicy": {
                        "@type": "MerchantReturnPolicy",
                        "returnPolicyCategory": "https://schema.org/MerchantReturnNotPermitted"
                    }
                },
                @if(isset($rating_schemas))
                "reviews": @json($rating_schemas)
                @endif
            }
        </script>

        <script type="application/ld+json">
            {
                "@context": "https://schema.org",
                "@type": "Trip",
                "name": "{{ $tripName }}",
                "description": "{{ $tripExcerpt }}",
                "itinerary": {
                    "@type": "ItemList",
                    "itemListElement": @json($itineraryItems)
                },
                "offers": {
                    "@type": "Offer",
                    "url": "{{ trailSlash(secureURL($canonical_url)) }}",
                    "priceCurrency": "{{ $currency_code }}",
                    "price": "{{ $pricing["discount_price"] ?? "0.00" }}",
                    "priceValidUntil": "{{ $priceValidUntil }}",
                    "availability": "https://schema.org/InStock"
                },
                "provider": {
                    "@type": "Organization",
                    "name": "{{ $siteName }}",
                    "url": "{{ trailSlash(secureURL(hostOrigin())) }}"
                }
            }
        </script>
        @if (isset($faq_schemas))
            <script type="application/ld+json">
                {
                    "@context": "https://schema.org",
                    "@type": "FAQPage",
                    "mainEntity": @json($faq_schemas)
                }
            </script>
        @endif
    @endif

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "{{ $siteName }}",
            "url": "{{ trailSlash(secureURL(hostOrigin())) }}",
            "mainEntityOfPage": {
                "@type": "WebPage",
                "@id": "{{ secureURL(hostOrigin()) }}",
                "name": "{{ $siteName }}"
            },
            "publisher": {
                "@type": "Organization",
                "name": "{{ $siteName }}",
                "url": "{{ trailSlash(secureURL(hostOrigin())) }}",
                "logo": {
                    "@type": "ImageObject",
                    "url": "{{ secureURL($logo) }}",
                    "width": "{{ $logoWidth }}",
                    "height": "{{ $logoHeight }}"
                }
            }
        }
    </script>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "{{ $siteName }}",
            "url": "{{ trailSlash(secureURL(hostOrigin())) }}",
            "logo": "{{ secureURL($logo) }}",
            "email": "{{ $contact_email }}",
            "telephone": "{{ $contact_telephone }}",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "{{ $agency->address1 ?? $agency->address2 }}",
                "addressLocality": "{{ $agency->city }}",
                "addressRegion": "{{ $agency->state }}",
                "postalCode": "{{ $agency->zipcode }}",
                "addressCountry": "{{ $countryCode }}"
            }
        }
    </script>
    @if (request()->route()->getName() === "page.show" && isset($post))
        @php
            $postDescription = $post->description ? strip_tags(json_decode($post->description, true)["blocks"][0]["data"]["text"] ?? "") : $description;
            $authorURL = route("author.index", $post->author->slug);
            $postImage = $ogImage ?? $twitterImage;
            $postImageHeight = $ogImageHeight ?? $twitterImageHeight;
            $postImageWidth = $ogImageWidth ?? $twitterImageWidth;
        @endphp

        <script type="application/ld+json">
            {
                    "@context": "http://schema.org/",
                    "mainEntityOfPage": "{{ trailSlash(secureURL($canonical_url)) }}",
                    "@type": "Article",
                    "headline": "{{ $post->title }}",
                    "datePublished": "{{ $post->created_at->format('Y-m-d') }}",
                    "dateModified": "{{ $post->updated_at->format('Y-m-d') }}",
                    "description": "{{ $postDescription }}",
                    @if($postImage)
                    "image": {
                        "@type": "ImageObject",
                        "height": "{{ $postImageHeight }}",
                        "width": "{{ $postImageWidth }}",
                        "url": "{{ secureURL($postImage) }}"
                    },
                    @endif
                    @if($post->author)
                    "author": {
                        "@type": "Person",
                        "name": "{{ $post->author->name }}",
                        "url": "{{ trailSlash(secureURL($authorURL)) }}"
                    },
                    @endif
                    "publisher": {
                        "@type": "Organization",
                        "name": "{{ $siteName }}",
                        "logo": {
                            "@type": "ImageObject",
                            "url": "{{ secureURL($logo) }}"
                        }
                    }
                }
        </script>
    @endif

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "TravelAgency",
            "name": "{{ $siteName }}",
            "url": "{{ trailSlash(secureURL(hostOrigin())) }}",
            "logo": "{{ secureURL($logo) }}",
            "telephone": "{{ $contact_telephone }}",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "{{ $agency->address1 ?? $agency->address2 }}",
                "addressLocality": "{{ $agency->city }}",
                "addressRegion": "{{ $agency->state }}",
                "postalCode": "{{ $agency->zipcode }}",
                "addressCountry": "{{ $countryCode }}"
            },
            "priceRange": "{{ $priceRange }}",
            "currenciesAccepted": "{{ $currency_code }}",
            "paymentAccepted": "{{ $paymentGateways }}"
        }
    </script>

    @if(isset($breadcrumbs) && count($breadcrumbs) > 0)

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": @json(breadcrumbSchemaMapper($breadcrumbs))
        }
    </script>
    @endif
    <!-- Title and Description Meta Tags -->
    @section("title")
        {{ $title }}
    @endsection

    <meta name="title" content="{{ $title }}" />
    <meta name="description" content="{{ $description }}" />
    <meta name="keywords" content="{{ $keywords }}" />

    <!-- Meta Author -->
    @if (request()->route()->getName() === "page.show" && isset($post))
        <meta name="author" content="{{ $post->author->name }}" />
        <meta name="article:author" content="{{ $post->author->name }}" />
    @endif

    <!-- Robots Meta Tag -->
    @if ($robots)
        <meta name="robots" content="{{ $robots }}" />
    @endif

    <!-- Open Graph Meta Tags -->
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    @if ($ogTitle)
        <meta property="og:title" content="{{ $ogTitle }}" />
    @endif

    @if ($ogDescription)
        <meta property="og:description" content="{{ $ogDescription }}" />
    @endif

    @if ($canonical_url)
        <meta
            property="og:url"
            content="{{ trailSlash(secureURL($canonical_url)) }}"
        />
    @endif

    @if ($siteName)
        <meta property="og:site_name" content="{{ $siteName }}" />
    @endif

    @if ($published_time)
        <meta property="og:published_time" content="{{ $published_time }}" />
    @endif

    @if ($updated_time)
        <meta property="og:updated_time" content="{{ $updated_time }}" />
    @endif

    @if ($modified_time)
        <meta property="og:modified_time" content="{{ $modified_time }}" />
    @endif

    @if ($ogImage)
        <meta property="og:image" content="{{ secureURL($ogImage) }}" />
        <meta property="og:image:secure_url" content="{{ secureURL($ogImage) }}" />
        <meta property="og:image:width" content="{{ $ogImageWidth }}" />
        <meta property="og:image:height" content="{{ $ogImageHeight }}" />
        <meta property="og:image:title" content="{{ $ogImageTitle }}" />
        <meta property="og:image:alt" content="{{ $ogImageAlt }}" />
        <meta property="og:image:type" content="image/{{ $ogImageType }}" />
    @endif

    <!-- Twitter Card Meta Tags -->
    <meta
        property="twitter:url"
        content="{{ trailSlash(secureURL($canonical_url)) }}"
    />
    @if ($twitterCard)
        <meta property="twitter:card" content="{{ $twitterCard }}" />
    @endif

    @if ($twitterTitle)
        <meta property="twitter:site" content="{{ $siteName }}" />
        <meta property="twitter:title" content="{{ $twitterTitle }}" />
    @endif

    @if ($twitterDescription)
        <meta property="twitter:description" content="{{ $twitterDescription }}" />
    @endif

    @if ($creator)
        <meta property="twitter:creator" content="{{ $creator }}" />
    @endif

    @if ($twitterImage)
        <meta property="twitter:image" content="{{ secureURL($twitterImage) }}" />
        <meta
            property="twitter:image:secure_url"
            content="{{ secureURL($twitterImage) }}"
        />
        <meta property="twitter:image:width" content="{{ $twitterImageWidth }}" />
        <meta
            property="twitter:image:height"
            content="{{ $twitterImageHeight }}"
        />
        <meta property="twitter:image:title" content="{{ $twitterImageTitle }}" />
        <meta property="twitter:image:alt" content="{{ $twitterImageAlt }}" />
        <meta
            property="twitter:image:type"
            content="image/{{ $twitterImageType }}"
        />
    @endif

    <!-- Additional Meta Tags -->
    @if ($generator)
        <meta name="generator" content="{{ $generator }}" />
    @endif

    @if ($published_time)
        <meta name="article:published_time" content="{{ $published_time }}" />
    @endif

    @if ($updated_time)
        <meta name="article:updated_time" content="{{ $updated_time }}" />
    @endif

    @if ($modified_time)
        <meta name="article:modified_time" content="{{ $modified_time }}" />
    @endif

    <!-- Meta Nitro Verify -->
    @if ($nitroVerify)
        <meta name="nitro-verify" content="{{ $nitroVerify }}" />
    @endif

    <!-- Canonical Link Tag -->
    @if ($canonical_url)
        <link rel="canonical" href="{{ trailSlash(secureURL($canonical_url)) }}" />
        <link
            rel="alternate"
            hreflang="x-default"
            href="{{ trailSlash(secureURL($canonical_url)) }}"
        />
    @endif

    <!-- Favicon and Apple Touch Icon -->
    @if ($icon)
        <link rel="shortcut icon" href="{{ $icon }}" type="image/x-icon" />
        <link rel="apple-touch-icon" href="{{ $icon }}" />
        <link rel="apple-touch-startup-image" href="{{ $icon }}" />
        <meta rel="apple-touch-icon-precomposed" content="{{ $icon }}" />
        <meta name="msapplication-logo" content="{{ $icon }}" />
        <meta name="msapplication-TileImage" content="{{ $icon }}" />
    @endif
@endif