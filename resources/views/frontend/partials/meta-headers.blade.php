@php
    $agency = agency();
    $countryName = isset($agency->countryDetails)?$agency->countryDetails->name:'';
    $siteName = $creator = $author = $articleAuthor = $agency ? $agency->title : env("APP_NAME", "Trip Cart");
    $generator = env("APP_NAME", "Trip Cart");
    // Determine robots meta tag
    $robots = "";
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
    // SEO meta tags
    $type = issetVal($seoMataHeaders["type"] ?? "");
    $section_title = $section_title ?? "";
    $title = issetVal($seoMataHeaders["title"] ?? $section_title);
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
    $ogTitle = $ogTitle ? $ogTitle : $title;
    $ogDescription = $ogDescription ? $ogDescription : $description;
    $twitterTitle = $twitterTitle ? $twitterTitle : $title;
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
    $icon = $icon?$icon:asset("images/favicon.ico");
    $logo = $logo?$logo: asset("images/tripCartLogoMain.svg");

    $tripEndDate = null;
    if(isset($dates)){
        $dateIndex = count($dates) - 1;
        $nestedIndex = count($dates[$dateIndex]) - 1;
        $endDateValue = $dates[$dateIndex][$nestedIndex]['end']['date'] ?? null;
        if ($endDateValue) {
            try {
                $date = new DateTime($endDateValue);
                $tripEndDate = $date->format('Y-m-d');
            } catch (Exception $e) {
            }
        }
    }
@endphp

<!-- Title and Description Meta Tags -->
@section("title")
    {{ $title }}
    {{-- | {{ config("app.name") }} --}}
@endsection

<meta property="title" content="{{ $title }}" />
<meta name="description" content="{{ $description }}" />
<meta property="description" content="{{ $description }}" />
<meta name="keywords" content="{{ $keywords }}" />
<meta property="keywords" content="{{ $keywords }}" />

@if ($agency)
    <link
        rel="sitemap"
        type="application/xml"
        title="Sitemap"
        href="{{ secureURL("sitemap/{$agency->domain}/sitemap.xml") }}"
    />
@endif

<!-- Meta Author -->
@if ($author)
    <meta name="author" content="{{ $author }}" />
    <meta property="author" content="{{ $author }}" />
@endif

<!-- Robots Meta Tag -->
@if ($robots)
    <meta name="robots" content="{{ $robots }}" />
    <meta property="robots" content="{{ $robots }}" />
@endif

<!-- Open Graph Meta Tags -->
<meta name="og:locale" content="en_US" />
<meta property="og:locale" content="en_US" />
<meta name="og:type" content="website" />
<meta property="og:type" content="website" />
@if ($ogTitle)
    <meta name="og:title" content="{{ $ogTitle }}" />
    <meta property="og:title" content="{{ $ogTitle }}" />
@endif

@if ($ogDescription)
    <meta name="og:description" content="{{ $ogDescription }}" />
    <meta property="og:description" content="{{ $ogDescription }}" />
@endif

@if ($canonical_url)
    <meta name="og:url" content="{{ secureURL($canonical_url) }}" />
    <meta property="og:url" content="{{ secureURL($canonical_url) }}" />
@endif

@if ($siteName)
    <meta name="og:site_name" content="{{ $siteName }}" />
    <meta property="og:site_name" content="{{ $siteName }}" />
@endif

@if ($published_time)
    <meta name="og:published_time" content="{{ $published_time }}" />
    <meta property="og:published_time" content="{{ $published_time }}" />
@endif

@if ($updated_time)
    <meta name="og:updated_time" content="{{ $updated_time }}" />
    <meta property="og:updated_time" content="{{ $updated_time }}" />
@endif

@if ($modified_time)
    <meta name="og:modified_time" content="{{ $modified_time }}" />
    <meta property="og:modified_time" content="{{ $modified_time }}" />
@endif

@if ($ogImage)
    <meta name="og:image" content="{{ secureURL($ogImage) }}" />
    <meta property="og:image" content="{{ secureURL($ogImage) }}" />
    <meta name="og:image:secure_url" content="{{ secureURL($ogImage) }}" />
    <meta property="og:image:secure_url" content="{{ secureURL($ogImage) }}" />
    <meta name="og:image:width" content="{{ $ogImageWidth }}" />
    <meta property="og:image:width" content="{{ $ogImageWidth }}" />
    <meta name="og:image:height" content="{{ $ogImageHeight }}" />
    <meta property="og:image:height" content="{{ $ogImageHeight }}" />
    <meta name="og:image:title" content="{{ $ogImageTitle }}" />
    <meta property="og:image:title" content="{{ $ogImageTitle }}" />
    <meta name="og:image:alt" content="{{ $ogImageAlt }}" />
    <meta property="og:image:alt" content="{{ $ogImageAlt }}" />
    <meta name="og:image:type" content="image/{{ $ogImageType }}" />
    <meta property="og:image:type" content="image/{{ $ogImageType }}" />
@endif

<!-- Twitter Card Meta Tags -->
<meta name="twitter:url" content="{{ secureURL($canonical_url) }}" />
<meta property="twitter:url" content="{{ secureURL($canonical_url) }}" />
@if ($twitterCard)
    <meta name="twitter:card" content="{{ $twitterCard }}" />
    <meta property="twitter:card" content="{{ $twitterCard }}" />
@endif

@if ($twitterTitle)
    <meta name="twitter:site" content="{{ $siteName }}" />
    <meta property="twitter:site" content="{{ $siteName }}" />
    <meta name="twitter:title" content="{{ $twitterTitle }}" />
    <meta property="twitter:title" content="{{ $twitterTitle }}" />
@endif

@if ($twitterDescription)
    <meta name="twitter:description" content="{{ $twitterDescription }}" />
    <meta property="twitter:description" content="{{ $twitterDescription }}" />
@endif

@if ($creator)
    <meta name="twitter:creator" content="{{ $creator }}" />
    <meta property="twitter:creator" content="{{ $creator }}" />
@endif

@if ($twitterImage)
    <meta name="twitter:image" content="{{ secureURL($twitterImage) }}" />
    <meta property="twitter:image" content="{{ secureURL($twitterImage) }}" />
    <meta
        name="twitter:image:secure_url"
        content="{{ secureURL($twitterImage) }}"
    />
    <meta
        property="twitter:image:secure_url"
        content="{{ secureURL($twitterImage) }}"
    />
    <meta name="twitter:image:width" content="{{ $twitterImageWidth }}" />
    <meta property="twitter:image:width" content="{{ $twitterImageWidth }}" />
    <meta name="twitter:image:height" content="{{ $twitterImageHeight }}" />
    <meta
        property="twitter:image:height"
        content="{{ $twitterImageHeight }}"
    />
    <meta name="twitter:image:title" content="{{ $twitterImageTitle }}" />
    <meta property="twitter:image:title" content="{{ $twitterImageTitle }}" />
    <meta name="twitter:image:alt" content="{{ $twitterImageAlt }}" />
    <meta property="twitter:image:alt" content="{{ $twitterImageAlt }}" />
    <meta name="twitter:image:type" content="image/{{ $twitterImageType }}" />
    <meta
        property="twitter:image:type"
        content="image/{{ $twitterImageType }}"
    />
@endif

<!-- Additional Meta Tags -->
@if ($generator)
    <meta name="generator" content="{{ $generator }}" />
    <meta property="generator" content="{{ $generator }}" />
@endif

@if ($published_time)
    <meta name="article:published_time" content="{{ $published_time }}" />
    <meta property="article:published_time" content="{{ $published_time }}" />
@endif

@if ($updated_time)
    <meta name="article:updated_time" content="{{ $updated_time }}" />
    <meta property="article:updated_time" content="{{ $updated_time }}" />
@endif

@if ($modified_time)
    <meta name="article:modified_time" content="{{ $modified_time }}" />
    <meta property="article:modified_time" content="{{ $modified_time }}" />
@endif

<meta name="article:author" content="{{ $articleAuthor }}" />
<meta property="article:author" content="{{ $articleAuthor }}" />

<!-- Meta Nitro Verify -->
@if ($nitroVerify)
    <meta name="nitro-verify" content="{{ $nitroVerify }}" />
    <meta property="nitro-verify" content="{{ $nitroVerify }}" />
@endif

<!-- Canonical Link Tag -->
@if ($canonical_url)
    <link rel="canonical" href="{{ secureURL($canonical_url) }}" />
    <link
        rel="alternate"
        hreflang="x-default"
        href="{{ secureURL($canonical_url) }}"
    />
@endif

<!-- Favicon and Apple Touch Icon -->
@if ($icon)
    <link rel="shortcut icon" href="{{ $icon }}" type="image/x-icon"/>
    <link rel="icon" href="{{ $icon }}" type="image/x-icon"/>
    <link rel="apple-touch-icon" href="{{ $icon }}" />
    <link rel="apple-touch-startup-image" href="{{ $icon }}" />
    <meta rel="apple-touch-icon-precomposed" content="{{ $icon }}" />
    <meta name="msapplication-logo" content="{{ $icon }}" />
    <meta property="msapplication-logo" content="{{ $icon }}" />
    <meta name="msapplication-TileImage" content="{{ $icon }}" />
    <meta property="msapplication-TileImage" content="{{ $icon }}" />
@endif

@if (isset($seo) && isset($seo->is_trip_schema_enabled))
    @push("scripts")
        <script type="application/ld+json">
            {
                    "@context": "http://schema.org",
                    "@graph": [
                        {
                            "@type": "WebSite",
                            "name": "{{ $siteTitle }}",
                            "url": "{{ secureURL(hostOrigin()) }}"
                        },
                        {
                            "@type": "WebPage",
                            "name": "{{ $title }}",
                            "url": "{{ secureURL($canonical_url) }}",
                            "description": "{{ $description }}",
                            "image": "{{ secureURL($ogImage) }}"
                        },
                        {
                            "@type": "TravelAgency",
                            "name": "{{ $siteName }}",
                            "url": "{{ secureURL(hostOrigin()) }}",
                            "logo": "{{ secureURL($logo) }}",
                            "contactPoint": {
                                "@type": "ContactPoint",
                                "contactType": "Customer Service",
                                "telephone": "{{ $contact_telephone }}",
                                "email": "{{ $contact_email }}"
                            },
                            "address": {
                                "@type": "PostalAddress",
                                "streetAddress": "{{ $agency->address1 }} {{ $agency->city }}, {{ $agency->state }} {{ $agency->zipcode }}",
                                "addressLocality": "{{ $agency->city }}",
                                "addressRegion": "{{ $agency->state }}",
                                "postalCode": "{{ $agency->zipcode }}",
                                "addressCountry": "{{$countryName}}"
                            }
                        },
                        {
                            "@type": "{{ $type }}",
                            "name": "{{ $title }}",
                            "url": "{{ secureURL($canonical_url) }}",
                            "description": "{{ $description }}",
                            "provider": {
                                "@type": "Organization",
                                "name": "{{ $title }}"
                            }
                        },
                        @if(isset($pricing) && isset($currency))
                        {
                            "@type": "Product",
                            "name": "{{ $title }}",
                            "description": "{{ $description }}",
                            "image": "{{ $ogImage?secureURL($ogImage):'' }}",
                            "brand": {
                                "@type": "Brand",
                                "name": "{{ $siteName }}"
                            },
                            "offers": {    
                                "@type": "Offer",
                                "url": "{{ secureURL($canonical_url) }}",
                                "priceCurrency": "{{ $currency }}",
                                "price": "{{ $pricing['starting_price'] }}",
                                "priceValidUntil": "{{ $tripEndDate }}",
                                "itemCondition": "http://schema.org/NewCondition",
                                "availability": "http://schema.org/InStock",
                                "discount": "{{$pricing['starting_price'] - $pricing['discount_price'] }}",
                                "discountCurrency": "{{ $currency }}",
                                "seller": {
                                    "@type": "Organization",
                                    "name": "{{ $siteTitle }}"
                                }
                            },
                            "aggregateRating": {
                                "@type": "AggregateRating",
                                "ratingValue": "",
                                "bestRating": "",
                                "worstRating": "",
                                "reviewCount": ""
                            },
                            "review": [
                                {
                                    "@type": "Review",
                                    "author": {
                                        "@type": "Person",
                                        "name": ""
                                    },
                                    "datePublished": "",
                                    "reviewBody": "",
                                    "reviewRating": {
                                        "@type": "Rating",
                                        "ratingValue": "",
                                        "bestRating": "",
                                        "worstRating": ""
                                    }
                                }
                            ]
                        }
                        @endif
                        @if(isset($faq_schemas) && count($faq_schemas))
                        ,
                        {
                            "@type": "FAQPage",
                            "mainEntity": @json($faq_schemas)
                        }
                        @endif
                        @if ($ogImage)
                        ,
                        {
                            "@type": "ImageObject",
                            "url": "{{ secureURL($ogImage) }}",
                            "width": "{{ $ogImageWidth }}",
                            "height": "{{ $ogImageHeight }}",
                            "contentUrl": "{{ secureURL($ogImage) }}",
                            "description": "{{ $ogImageAlt }}"
                        }
                        @endif
                        @if ($twitterImage)
                        ,
                        {
                            "@type": "ImageObject",
                            "url": "{{ secureURL($twitterImage) }}",
                            "width": "{{ $twitterImageWidth }}",
                            "height": "{{ $twitterImageHeight }}",
                            "contentUrl": "{{ secureURL($twitterImage) }}",
                            "description": "{{ $twitterImageAlt }}"
                        }
                        @endif
                    ]
                }
        </script>
    @endpush
@endif
