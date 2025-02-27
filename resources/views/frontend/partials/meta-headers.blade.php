@php
    $agency = agency();
    $countryName = isset($agency->countryDetails) ? $agency->countryDetails->name : "";
    $siteName = $creator = $author = $articleAuthor = $agency ? $agency->title : env("APP_NAME", "Tripcart");
    $generator = env("APP_NAME", "Tripcart");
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
    $contact_telephone = $contact_telephone ?? trim("$agency->phone_code $agency->phone_number") ;
    $icon = $icon ? $icon : asset("images/favicon.ico");
    $logo = $logo ?: asset("images/tripCartLogoMain.svg");
    $logoWidth = 100;
    $logoHeight = 100;

    if (file_exists(public_path($logo))) {
        list($logoWidth, $logoHeight) = getimagesize($logo);
    }
    $tripEndDate = null;
    if (isset($dates) && count($dates)) {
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
    $paymentGateways = acceptedPaymentGateways()??'';
    $paymentGateways = $paymentGateways?$paymentGateways->map(fn($item) => $item->payment_label)->implode(', '):'';
    $priceRange = agencyPriceRange();
    
@endphp

<!-- Title and Description Meta Tags -->
@section("title")
    {{ $title }}
@endsection

<meta name="title" content="{{ $title }}" />
<meta name="description" content="{{ $description }}" />
<meta name="keywords" content="{{ $keywords }}" />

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

<meta name="article:author" content="{{ $articleAuthor }}" />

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
@if(request()->route()->getName()==="trip.detail")
<script type="application/ld+json">
    {
        "@context": "https://schema.org/",
        "@type": "Product",
        "name": "Tour Name",
        "image": [
            "https://example.com/photos/1x1/product.jpg",
            "https://example.com/photos/4x3/product.jpg",
            "https://example.com/photos/16x9/product.jpg"
        ],
        "description": "Tour Excerpt",
        "brand": {
            "@type": "Brand",
            "name": "TOUR NAME"
        },
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": "5",
            "bestRating": "5",
            "worstRating": "1",
            "reviewCount": "13"
        },
        "offers": {
            "@type": "Offer",
            "url": "TOUR URL",
            "priceCurrency": "TOUR CURRENCY",
            "price": "TOUR PRICE",
            "priceValidUntil": "2030-12-31",
            "availability": "https://schema.org/InStock"
        },
        "reviews": [
            {
                "@type": "Review",
                "reviewBody": "REVIEW TEXT",
                "author": {
                    "@type": "Person",
                    "name": "REVIEW AUTHOR"
                },
                "datePublished": "REVIEW DATE",
                "reviewRating": {
                    "@type": "Rating",
                    "ratingValue": "REVIEW RATING"
                },
                "publisher": {
                    "@type": "Organization",
                    "name": "AGENCY NAME"
                }
            },
            {
                "@type": "Review",
                "reviewBody": "REVIEW TEXT",
                "author": {
                    "@type": "Person",
                    "name": "REVIEW AUTHOR"
                },
                "name": "TOUR NAME",
                "datePublished": "REVIEW DATE",
                "reviewRating": {
                    "@type": "Rating",
                    "ratingValue": "REVIEW SCORE"
                },
                "publisher": {
                    "@type": "Organization",
                    "name": "AGENCY NAME"
                }
            }
        ]
    }
</script>

<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Trip",
        "name": "Amazing European Tour",
        "description": "A 10-day guided tour through Europe's most iconic cities including Paris, Rome, and Barcelona.",
        "itinerary": {
            "@type": "ItemList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "item": {
                        "@type": "TouristAttraction",
                        "name": "Eiffel Tower",
                        "description": "add description here"
                    }
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "item": {
                        "@type": "TouristAttraction",
                        "name": "Colosseum",
                        "description": "add description here"
                    }
                },
                {
                    "@type": "ListItem",
                    "position": 3,
                    "item": {
                        "@type": "TouristAttraction",
                        "name": "Sagrada Familia",
                        "description": "add description here"
                    }
                }
            ]
        },
        "offers": {
            "@type": "Offer",
            "url": "https://example.com/amazing-european-tour",
            "priceCurrency": "USD",
            "price": "1299.00",
            "priceValidUntil": "2030-12-31",
            "availability": "https://schema.org/InStock"
        },
        "provider": {
            "@type": "Organization",
            "name": "AGENCY NAME",
            "url": "WEBSITE URL"
        }
    }
</script>

<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
            {
                "@type": "Question",
                "name": "What is your return policy?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Our return policy lasts 30 days from the date of purchase. If 30 days have gone by since your purchase, unfortunately, we can’t offer you a refund or exchange."
                }
            },
            {
                "@type": "Question",
                "name": "How do I track my order?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Once your order is shipped, you will receive an email with a tracking number and a link to track your package."
                }
            },
            {
                "@type": "Question",
                "name": "Do you offer international shipping?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Yes, we offer international shipping to select countries. Shipping fees and delivery times vary depending on your location."
                }
            }
        ]
    }
</script>
@endif
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "{{$siteName}}",
        "url": "{{ trailSlash(secureURL(hostOrigin())) }}",
        "mainEntityOfPage": {
            "@type": "WebPage",
            "@id": "{{ secureURL(hostOrigin()) }}",
            "name": "{{$siteName}}"
        },
        "publisher": {
            "@type": "Organization",
            "name": "{{$siteName}}",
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
        "name": "{{$siteName}}",
        "url": "{{ trailSlash(secureURL(hostOrigin())) }}",
        "logo": "{{ secureURL($logo) }}",
        "email": "{{ $contact_email }}",
        "telephone": "{{ $contact_telephone }}",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "{{ $agency->address1??$agency->address2 }}",
            "addressLocality": "{{ $agency->city }}",
            "addressRegion": "{{$agency->state}}",
            "postalCode": "{{$agency->zipcode}}",
            "addressCountry": "{{$agency->countryDetails->name??''}}"
        }
    }
</script>
@if(request()->route()->getName()==="page.show")
<script type="application/ld+json">
    {
        "@context": "http://schema.org/",
        "mainEntityOfPage": "ARTICLE URL",
        "@type": "Article",
        "headline": "ARTICLE TITLE",
        "datePublished": "2025-01-26",
        "dateModified": "2025-01-26",
        "description": "EXCERPT",
        "image": {
            "@type": "ImageObject",
            "height": "518",
            "width": "1024",
            "url": "FEATURED IMAGE URL"
        },
        "author": {
            "@type": "Person",
            "name": "AUTHOR NAME",
            "url": "AUTHOR ARCHIVE LINK"
        },
        "publisher": {
            "@type": "Organization",
            "name": "AGENCY NAME",
            "logo": {
                "@type": "ImageObject",
                "url": "SITE LOGO URL"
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
            "streetAddress": "{{ $agency->address1??$agency->address2 }}",
            "addressLocality": "{{ $agency->city }}",
            "addressRegion": "{{$agency->state}}",
            "postalCode": "{{$agency->zipcode}}",
            "addressCountry": "{{$agency->countryDetails->name??''}}"
        },
        "priceRange": "{{ $priceRange }}",
        "currenciesAccepted": "{{ $agency->currency }}",
        "paymentAccepted": "{{ $paymentGateways }}"
    }
</script>
