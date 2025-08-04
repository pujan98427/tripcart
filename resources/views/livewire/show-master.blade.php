@push('styles')
    {{-- Font Preload Links --}}
    <link rel="preload" href="{{$bodyFontLink}}?v={{ config('app.app_version') }}" as="style" onload="this.onload=null;this.rel='stylesheet'" data-font-link="body-font" crossorigin>
    <noscript><link rel="stylesheet" href="{{$bodyFontLink}}" data-font-link="body-font"></noscript>
    
    @if($headingFontLink !== $bodyFontLink)
        <link rel="preload" href="{{$headingFontLink}}?v={{ config('app.app_version') }}" as="style" onload="this.onload=null;this.rel='stylesheet'" data-font-link="heading-font" crossorigin>
        <noscript><link rel="stylesheet" href="{{$headingFontLink}}" data-font-link="heading-font"></noscript>
    @endif
    
    <style>
        :root{
            --heading-h1-size: {{$h1Size}};
            --heading-h2-size: {{$h2Size}};
            --heading-h3-size: {{$h3Size}};
            --heading-h4-size: {{$h4Size}};
            --heading-h5-size: {{$h5Size}};
            --heading-h6-size: {{$h6Size}};
            --text-base: {{$bodyTextSize}};
            --tripCart-fontFamily: {{$bodyFontFamily}};
            --tripCart-heading-fontFamily: {{$headingFontFamily}};
            --button-font-size: {{$btnFontSize}};
            --button-border-radius-top: {{$btnBorderRadiusTop}};
            --button-border-radius-right: {{$btnBorderRadiusRight}};
            --button-border-radius-bottom: {{$btnBorderRadiusBottom}};
            --button-border-radius-left: {{$btnBorderRadiusLeft}};
            --button-font-color: {{$btnFontColor}};
            --button-bg-color: {{$btnBgColor}};
            --button-border-color: {{$btnBorderColor}};
            --button-hover-font-color: {{$btnHoverFontColor}};
            --button-hover-bg-color: {{$btnHoverBgColor}};
            --button-hover-border-color: {{$btnHoverBorderColor}};
            --base-color-100: {{$headingColor}};
            --base-color-80: {{$bodyColor}};
            --primary-color-100: {{$brandColor}};
            --scroll-to-top-bg: {{$scrollToTopBgColor}};
            --scroll-to-top-size: {{$scrollToTopSize}};
            --scroll-to-top-right-offset: {{$scrollToTopRightOffset}};
            --scroll-to-top-bottom-offset: {{$scrollToTopBottomOffset}};
        }
        ::selection{
            background:rgb(var(--primary-color-100)) !important;
            color:rgb(var(--white-color)) !important;
        }
    </style> 
@endpush
<!-- @push("scripts")
    <script>
        const bodyFontLink = document.createElement("link");
        bodyFontLink.type = "text/css";
        bodyFontLink.rel = "stylesheet";
        bodyFontLink.href = '{{$bodyFontLink}}';
        bodyFontLink.setAttribute('data-font-link', 'body-font');
        document.head.appendChild(bodyFontLink);

        if('{{$headingFontLink}}' !== '{{$bodyFontLink}}'){
            const headingFontLink = document.createElement("link");
            headingFontLink.type = "text/css";
            headingFontLink.rel = "stylesheet";
            headingFontLink.href = '{{$headingFontLink}}';
            headingFontLink.setAttribute('data-font-link', 'heading-font');
            document.head.appendChild(headingFontLink);
        }
    </script>
@endpush -->
<p></p>