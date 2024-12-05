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
    </style>
@endpush

@section('content')
@livewire('header', ['navigations' => $navigations])


{!! $renderedHtmlComponents !!}
{{-- <h3>This will be your subdomain : <b>{{ $domain }}</b></h3>--}}
@endsection
@push('scripts')
<script></script>
@endpush
