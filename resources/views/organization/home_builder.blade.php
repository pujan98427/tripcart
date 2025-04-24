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

    [class*="-animation"]:not(.clip_in-animation) {
        --ease: cubic-bezier(0.25,0.1,0,1);
        --ease-in-out: cubic-bezier(0.175, 0.885, 0.32, 1.275);
        transition-property: opacity, transform, filter;
        transition-duration: var(--animation-duration, 1s);
        animation-duration: var(--animation-duration, 1s);
        animation-delay: 0s;
        animation-iteration-count: 1;
        animation-fill-mode: forwards;
        opacity: 0;
    }

    @media screen and (min-width: 420px) {
        [class*="-animation"]:not(.clip_in-animation) {
            animation-delay: var(--animation-delay, 0.2s);
        }
    }

    .animation-duration-fast {
        --animation-duration: 0.3s;
    }

    .animation-duration-medium {
        --animation-duration: 0.6s;
    }

    .slide_up_fade_in-animation.animate-visible {
        transform-origin: 50% 50%;
        animation-timing-function: var(--ease);
        animation-name: slide-up-fade-in;
    }

    .slide_down_fade_in-animation.animate-visible {
        transform-origin: 50% 50%;
        animation-timing-function: var(--ease);
        animation-name: slide-down-fade-in;
    }


    .slide_left_fade_in-animation.animate-visible {
        transform-origin: 50% 50%;
        animation-timing-function: var(--ease);
        animation-name: slide-left-fade-in;
    }

    .slide_right_fade_in-animation.animate-visible {
        transform-origin: 50% 50%;
        animation-timing-function: var(--ease);
        animation-name: slide-right-fade-in;
    }

    .clip_in-animation {
        clip-path: ellipse(0% 100% at 0 0);
        -webkit-clip-path: ellipse(0% 100% at 0 0);
        transition-property: clip-path, -webkit-clip-path;
        transform: translateZ(0);
    }

    .clip_in-animation.animate-visible {
        animation: clipIn;
        transition-timing-function: var(--ease);
        animation-iteration-count: 1;
        animation-fill-mode: forwards;
        transition-duration: var(--animation-duration, 1s);
        animation-duration: var(--animation-duration, 1s);
        animation-delay: var(--animation-delay, 0.2s);
    }

    @keyframes slide-up-fade-in {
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

    @keyframes slide-down-fade-in {
        0% {
            opacity: 0;
            transform: translate(0px, -6.25rem);
        }
        100% {
            opacity: 1;
            transform: translate(0px, 0px);
        }
    }

    @keyframes slide-left-fade-in {
        0% {
            opacity: 0;
            filter: blur(5px);
            transform: translate(-6.25rem, 0px);
        }
        100% {
            opacity: 1;
            filter: blur(0);
            transform: translate(0px, 0px);
        }
    }

    @keyframes slide-right-fade-in {
        0% {
            opacity: 0;
            filter: blur(5px);
            transform: translate(6.25rem, 0px);
        }
        100% {
            opacity: 1;
            filter: blur(0);
            transform: translate(0px, 0px);
        }
    }

    @keyframes clipIn {
        0% {
            filter: blur(5px);
            clip-path: polygon(0 0, 10% 0, 0% 100%, 0% 100%);
        }
        100% {
            filter: blur(0);
            clip-path: polygon(0 0, 100% 0, 100% 100%, 0% 100%);
        }
    }


    .zoom_in-animation.animate-visible {
        animation-timing-function: var(--ease-in-out);
        animation-name: zoom-in;
    }

    .zoom_out-animation.animate-visible {
        animation-timing-function: var(--ease-in-out);
        animation-name: zoom-out;
    }

    .zoom_in_up-animation.animate-visible {
        animation-timing-function: var(--ease-in-out);
        animation-name: zoom-in-up;
    }

    .zoom_in_down-animation.animate-visible {
        animation-timing-function: var(--ease-in-out);
        animation-name: zoom-in-down;
    }

    .zoom_in_right-animation.animate-visible {
        animation-timing-function: var(--ease-in-out);
        animation-name: zoom-in-right;
    }

    .zoom_in_left-animation.animate-visible {
        animation-timing-function: var(--ease-in-out);
        animation-name: zoom-in-left;
    }

    .zoom_out_up-animation.animate-visible {
        animation-timing-function: var(--ease-in-out);
        animation-name: zoom-out-up;
    }

    .zoom_out_down-animation.animate-visible {
        animation-timing-function: var(--ease-in-out);
        animation-name: zoom-out-down;
    }

    .zoom_out_right-animation.animate-visible {
        animation-timing-function: var(--ease-in-out);
        animation-name: zoom-out-right;
    }

    .zoom_out_left-animation.animate-visible {
        animation-timing-function: var(--ease-in-out);
        animation-name: zoom-out-left;
    }

    @keyframes zoom-in {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: scale(0.6);
        }
        to {
            opacity: 1;
            filter: blur(0px);
            transform: translateZ(0) scale(1);
        }
    }

    @keyframes zoom-out {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: scale(1.2);
        }
        to {
            opacity: 1;
            filter: blur(0px);
            transform: translateZ(0) scale(1);
        }
    }

    @keyframes zoom-in-up {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: translate3d(0, 100px, 0) scale(0.6);
        }
        to {
            opacity: 1;
            filter: blur(0px);
            transform: translateZ(0) scale(1);
        }
    }

    @keyframes zoom-in-down {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: translate3d(0, -100px, 0) scale(0.6);
        }
        to {
            opacity: 1;
            filter: blur(0px);
            transform: translateZ(0) scale(1);
        }
    }

    @keyframes zoom-in-left {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: translate3d(100px, 0, 0) scale(0.6);
        }
        to {
            opacity: 1;
            filter: blur(0);
            transform: translateZ(0) scale(1);
        }
    }

    @keyframes zoom-in-right {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: translate3d(-100px, 0, 0) scale(0.6);
        }
        to {
            opacity: 1;
            filter: blur(0px);
            transform: translateZ(0) scale(1);
        }
    }

    /* zoom out */
    @keyframes zoom-out-up {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: translate3d(0, 100px, 0) scale(1.2);
        }
        to {
            opacity: 1;
            filter: blur(0px);
            transform: translateZ(0) scale(1);
        }
    }

    @keyframes zoom-out-down {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: translate3d(0, -100px, 0) scale(1.2);
        }
        to {
            opacity: 1;
            filter: blur(0px);
            transform: translateZ(0) scale(1);
        }
    }

    @keyframes zoom-out-left {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: translate3d(100px, 0, 0) scale(1.2);
        }
        to {
            opacity: 1;
            filter: blur(0px);
            transform: translateZ(0) scale(1);
        }
    }

    @keyframes zoom-out-right {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: translate3d(-100px, 0, 0) scale(1.2);
        }
        to {
            opacity: 1;
            filter: blur(0px);
            transform: translateZ(0) scale(1);
        }
    }

    .flip_left-animation.animate-visible {
        transform: perspective(2500px) rotate(0);
        backface-visibility: hidden;
        animation-timing-function: var(--ease-in-out);
        animation-name: flip-left;
    }

    .flip_right-animation.animate-visible {
        transform: perspective(2500px) rotate(0);
        backface-visibility: hidden;
        animation-timing-function: var(--ease-in-out);
        animation-name: flip-right;
    }

    .flip_up-animation.animate-visible {
        transform: perspective(2500px) rotate(0);
        backface-visibility: hidden;
        animation-timing-function: var(--ease-in-out);
        animation-name: flip-up;
    }

    .flip_down-animation.animate-visible {
        transform: perspective(2500px) rotate(0);
        backface-visibility: hidden;
        animation-timing-function: var(--ease-in-out);
        animation-name: flip-down;
    }

    @keyframes flip-left {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: perspective(2500px) rotateY(-100deg);
        }
        to {
            opacity: 1;
            filter: blur(0);
            transform: perspective(2500px) rotateY(0);
        }
    }

    @keyframes flip-right {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: perspective(2500px) rotateY(100deg);
        }
        to {
            opacity: 1;
            filter: blur(0px);
            transform: perspective(2500px) rotateY(0);
        }
    }

    @keyframes flip-up {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: perspective(2500px) rotateX(-100deg);
        }
        to {
            opacity: 1;
            filter: blur(0px);
            transform: perspective(2500px) rotateX(0);
        }
    }

    @keyframes flip-down {
        from {
            opacity: 0;
            filter: blur(5px);
            transform: perspective(2500px) rotateX(100deg);
        }
        to {
            opacity: 1;
            filter: blur(0px);
            transform: perspective(2500px) rotateX(0);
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
        if (els) {
            elements.push(...Array.from(els));
        }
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
                if (entry.isIntersecting && !entry.target.classList.contains("animate-visible")) {
                    entry.target.classList.add("animate-visible");
                    observer.unobserve(entry.target);
                }
            });
        }, options);
        observer.observe(el);
    }

    scrollTrigger(animationClasses, {
    });

</script>
@endpush
