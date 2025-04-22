@extends('layouts.master', ['class' => 'home'])
@section('meta')
    @include('frontend.partials.meta-headers', ['section_title' => $agencyTitle])
@endsection
@push("styles")
    <style>
        :root {
            --section-spacing: 40px 0 0 0;
        }

        @media screen and (min-width: 767px) {
            :root {
                --section-spacing: 96px 0 0 0;
            }
        }

        @keyframes scroll {
            to {
                translate: calc(-4 * 15rem)
            }
        }

        .animate {
            animation: scroll 10s linear infinite;
        }

        .animate:hover {
            animation-play-state: paused;
            /* Stop the animation on hover */
            transform: translatex(10px);
            /* Move the element up slightly */
            transition: transform 0.3s ease;
            /* Smooth transition duration and easing */
        }

        .animationRight {
            animation: scroll 10s reverse infinite;
        }

        .animationRight:hover {
            animation-play-state: paused;
            /* Stop the animation on hover */
            transform: translatex(-10px);
            /* Move the element up slightly */
            transition: transform 0.3s ease;
            /* Smooth transition duration and easing */
        }

        [class*="animation"] {
            transition-property: opacity, transform, filter;
            transition-duration: var(--transition-duration);
            animation-duration: var(--animation-duration);
            animation-delay: var(--animation-delay);
            animation-iteration-count: 1;
            animation-fill-mode: forwards;
            opacity: 0;
        }

        .animation-duration-slow {
            --animation-duration: 0.3s;
        }

        .animation-duration-fast {
            --animation-duration: 0.6s;
        }

        .animation-delay-medium {
            --animation-duration: 1.5s;
        }

        .fade_in-animation.animate-visible {
            transform-origin: 50% 50%;
            animation-timing-function: cubic-bezier(0.25,0.1,0,1);
            animation-name: fade-in;
        }

        @keyframes fade-in {
            0% {
                opacity: 0;
                filter: blur(5px);
                transform: translate(0px, 6.25rem);
            }
            100% {
                opacity: 1;
                filter: blur(0);
                transform: translate(0px, 0px);
            }
        }

        .zoom_in-animation.animate-visible {
            animation-timing-function: cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation-name: zoom-in;
        }

        @keyframes zoom-in {
            from {
                opacity: 0;
                filter: blur(5px);
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                filter: blur(0px);
                transform: translateZ(0) scale(1);
            }
        }
    </style>
@endpush

@section('content')
@livewire('header')


{!! $renderedHtmlComponents !!}
{{-- <h3>This will be your subdomain : <b>{{ $domain }}</b></h3>--}}
@endsection
@push('scripts')
<script>
    const animationClasses = ['[class*="animation"]', ".clipIn"];

    function scrollTrigger(selector, options = {}) {
    const elements = [];
    selector.forEach((selector) => {
        const els = document.querySelectorAll(selector);
        elements.push(...Array.from(els));
    });

    elements.forEach((el) => {
        addObserver(el, options);
    });
    }

    function addObserver(el, options) {
    if (!("IntersectionObserver" in window)) {
        entry.target.classList.add("animate-visible");
        return;
    }
    let observer = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
        entry.target.classList.toggle("animate-visible", entry.isIntersecting);
        });
    }, options);
    observer.observe(el);
    }

    scrollTrigger(animationClasses, {
    });

</script>
@endpush
