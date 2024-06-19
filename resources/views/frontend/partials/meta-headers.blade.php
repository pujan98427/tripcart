@php
    $siteName = $creator = agency("title");
    $generator = $author = $articleAuthor = env("APP_NAME", "Trip Cart");
    // Determine robots meta tag
    $robots = "";
    if (isset($seoData)) {
        $robots .= issetVal($seoData["index"]) ? "index" : "";
        $robots .= issetVal($seoData["no_index"]) ? " noindex" : "";
        $robots .= issetVal($seoData["no_follow"]) ? " nofollow" : "";
        $robots .= issetVal($seoData["no_image_index"]) ? " noimageindex" : "";
        $robots .= issetVal($seoData["no_snippet"]) ? " nosnippet" : "";
        $robots .= issetVal($seoData["no_archive"]) ? " noarchive" : "";
    } else {
        $robots = "index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large";
    }

    // SEO meta tags
    $title = issetVal($seoData["title"] ?? ($title ?? ($tripTitle ?? "")));
    $nitroVerify = issetVal($seoData["nitro_verify"] ?? "");
    $description = issetVal($seoData["description"] ?? ($decodedDescription ?? ($decodedtripDescription ?? "")));
    $keywords = issetVal($seoData["keywords"] ?? ($title ?? ($tripTitle ?? "")));

    // Facebook Open Graph meta tags
    $ogTitle = issetVal($seoFacebook["title"] ?? ($title ?? ($tripTitle ?? "")));
    $ogDescription = issetVal($seoFacebook["description"] ?? ($decodedDescription ?? ($decodedtripDescription ?? "")));
    $ogImage = issetVal($seoFacebook["image"] ?? (isset($galleries) && $galleries->count() > 0 ? $galleries->first()["image"] : ""));
    $ogUrl = url()->current();
    $ogImageType = $ogImage ? pathinfo($ogImage, PATHINFO_EXTENSION) : "jpg";
    // Twitter meta tags
    $twitterTitle = issetVal($seoTwitter["title"] ?? ($title ?? ($tripTitle ?? "")));
    $twitterDescription = issetVal($seoTwitter["description"] ?? ($decodedDescription ?? ($decodedtripDescription ?? "")));
    $twitterImage = issetVal($seoTwitter["image"] ?? (isset($galleries) && $galleries->count() > 0 ? $galleries->first()["image"] : ""));
    $twitterCard = "summary_large_image";
    $twitterUrl = url()->current();
    $twitterImageType = $twitterImage ? pathinfo($twitterImage, PATHINFO_EXTENSION) : "jpg";

    $published_time = $updated_time = $modified_time = '';
    $icon = $ogImage ?? ($twitterImage ?? asset("images/TravelSassLogo.svg"));
@endphp

<!-- Title and Description Meta Tags -->
<meta name="title" content="{{ $title }}" />
<meta property="title" content="{{ $title }}" />
<meta name="description" content="{{ $description }}" />
<meta property="description" content="{{ $description }}" />
<meta name="keywords" content="{{ $keywords }}" />
<meta property="keywords" content="{{ $keywords }}" />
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

@if ($ogUrl)
    <meta name="og:url" content="{{ $ogUrl }}" />
    <meta property="og:url" content="{{ $ogUrl }}" />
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
    <meta name="og:image" content="{{ $ogImage }}" />
    <meta property="og:image" content="{{ $ogImage }}" />
    <meta name="og:image:secure_url" content="{{ $ogImage }}" />
    <meta property="og:image:secure_url" content="{{ $ogImage }}" />
    <meta name="og:image:width" content="1200" />
    <meta property="og:image:width" content="1200" />
    <meta name="og:image:height" content="630" />
    <meta property="og:image:height" content="630" />
    <meta name="og:image:alt" content="{{ $ogTitle }}" />
    <meta property="og:image:alt" content="{{ $ogTitle }}" />
    <meta name="og:image:type" content="image/{{ $ogImageType }}" />
    <meta property="og:image:type" content="image/{{ $ogImageType }}" />
@endif

<!-- Twitter Card Meta Tags -->
<meta name="twitter:url" content="{{ url()->current() }}" />
<meta property="twitter:url" content="{{ url()->current() }}" />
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
    <meta name="twitter:image" content="{{ $twitterImage }}" />
    <meta property="twitter:image" content="{{ $twitterImage }}" />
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

{{--
    <!-- Meta Google Site Verification -->
    <meta name="google-site-verification" content="google-site-verification" />
    <meta property="google-site-verification" content="google-site-verification" />
    <!-- Meta Bing Site Verification -->
    <meta name="msvalidate.01" content="msvalidate.01" />
    <meta property="msvalidate.01" content="msvalidate.01" />
    <!-- Meta Yandex Site Verification -->
    <meta name="yandex-verification" content="yandex-verification" />
    <meta property="yandex-verification" content="yandex-verification" />
    <!-- Meta Baidu Site Verification -->
    <meta name="baidu-site-verification" content="baidu-site-verification" />
    <meta property="baidu-site-verification" content="baidu-site-verification" />
    <!-- Meta Naver Site Verification -->
    <meta name="naver-site-verification" content="naver-site-verification" />
    <meta property="naver-site-verification" content="naver-site-verification" />
    <!-- Meta Yahoo Site Verification -->
    <meta name="alexaVerifyID" content="alexaVerifyID" />
    <meta property="alexaVerifyID" content="alexaVerifyID" />
    <!-- Meta Pinterest Site Verification -->
    <meta name="p:domain_verify" content="p:domain_verify" />
    <meta property="p:domain_verify" content="p:domain_verify" />
    <!-- Meta Facebook Site Verification -->
    <meta name="facebook-domain-verification" content="facebook-domain-verification" />
    <meta property="facebook-domain-verification" content="facebook-domain-verification" />
    <!-- Meta Twitter Site Verification -->
    <meta name="twitter:site" content="twitter:site" />
    <meta property="twitter:site" content="twitter:site" />
--}}

<!-- Canonical Link Tag -->
<link rel="canonical" href="{{ url()->current() }}" />
<link rel="alternate" hreflang="x-default" href="{{ url()->current() }}" />

<!-- Favicon and Apple Touch Icon -->
@if ($icon)
    <link rel="shortcut icon" href="{{ $icon }}" type="" />
    <link rel="icon" href="{{ $icon }}" />
    <link rel="apple-touch-icon" href="{{ $icon }}" />
    <link rel="apple-touch-startup-image" href="{{ $icon }}" />
    <meta rel="apple-touch-icon-precomposed" content="{{ $icon }}" />
    <meta name="msapplication-logo" content="{{ $icon }}" />
    <meta property="msapplication-logo" content="{{ $icon }}" />
    <meta name="msapplication-TileImage" content="{{ $icon }}" />
    <meta property="msapplication-TileImage" content="{{ $icon }}" />
@endif

{{--
    <meta name="msapplication-TileColor" content="#ffffff" />
    <meta property="msapplication-TileColor" content="#ffffff" />
    <meta
    name="msapplication-TileImage"
    content="/sites/default/files/mstile-144x144.png"
    />
    <meta
    property="msapplication-TileImage"
    content="/sites/default/files/mstile-144x144.png"
    />
    <meta name="application-name" content="name=msapplication-config" />
    <meta property="application-name" content="name=msapplication-config" />
    <meta
    name="msapplication-config"
    content="/sites/default/files/browserconfig.xml"
    />
    <meta
    property="msapplication-config"
    content="/sites/default/files/browserconfig.xml"
    />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta property="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black" />
    <meta property="apple-mobile-web-app-status-bar-style" content="black" />
    <meta name="apple-mobile-web-app-title" content="City of Boston" />
    <meta property="apple-mobile-web-app-title" content="City of Boston" />
    <meta name="apple-mobile-web-app-orientation" content="portrait" />
    <meta property="apple-mobile-web-app-orientation" content="portrait" />
    <meta name="apple-touch-fullscreen" content="yes" />
    <meta property="apple-touch-fullscreen" content="yes" />
--}}

<script type="application/ld+json">
    {
        "@context": "http://schema.org",
        "@type": "Trip",
        "name": "{{ $title }}",
        "url": "{{ url()->current() }}",
        "description": "{{ $description }}",
        "provider": {
            "@type": "Organization",
            "name": "{{ $title }}"
        }
    }
</script>
