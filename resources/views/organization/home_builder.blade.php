@extends('layouts.master', ['class' => 'home'])
@section('meta')
    @include('frontend.partials.meta-headers', [
        'section_title' => $agencyTitle,
        'faq_schemas' => $componentFaqSchemas ?? []
    ])
@endsection
@push("styles")
    @vite('resources/scss/animation.scss')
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

    </style>
@endpush

@section('content')
@livewire('header')


{!! $renderedHtmlComponents !!}
{{-- <h3>This will be your subdomain : <b>{{ $domain }}</b></h3>--}}
@endsection
@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
      const lazyBackgrounds = document.querySelectorAll(".lazy-bg");
  
      if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver((entries, obs) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              const el = entry.target;
              el.style.backgroundImage = `url('${el.dataset.bg}')`;
              el.classList.remove("lazy-bg");
              obs.unobserve(el);
            }
          });
        });
  
        lazyBackgrounds.forEach(bg => observer.observe(bg));
      } else {
        // Fallback for old browsers
        lazyBackgrounds.forEach(bg => {
          bg.style.backgroundImage = `url('${bg.dataset.bg}')`;
        });
      }
    });

    const animationClasses = ['[class*="animation"]'];
    
    function scrollTrigger(selector, options = {}) {
        // Since we only have one selector, we can use it directly
        const elements = document.querySelectorAll(selector[0]);
        
        if (!elements.length) return;
        
        // Create a single observer for all elements
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting && !entry.target.classList.contains("animate-visible")) {
                    entry.target.classList.add("animate-visible");
                    // Unobserve after animation is triggered
                    observer.unobserve(entry.target);
                }
            });
        }, {
            ...options,
            // Add a small delay to batch process entries
            rootMargin: '0px 0px -10% 0px',
            threshold: 0
        });

        // Observe all elements at once
        elements.forEach(el => observer.observe(el));
    }

    // Add a small delay before initializing to ensure DOM is ready
    requestAnimationFrame(() => {
        scrollTrigger(animationClasses);
    });
</script>
@endpush