@extends('layouts.master')

<style>
    @keyframes scroll {
        to {
            translate: calc(-4 * 15rem)
        }
    }

    .animate {
        animation: scroll 10s linear infinite;
    }

    .animate:hover {
        animation-play-state: paused; /* Stop the animation on hover */
        transform: translatex(10px); /* Move the element up slightly */
        transition: transform 0.3s ease; /* Smooth transition duration and easing */
    }

    .animationRight {
        animation: scroll 10s reverse infinite;
    }

    .animationRight:hover {
        animation-play-state: paused; /* Stop the animation on hover */
        transform: translatex(-10px); /* Move the element up slightly */
        transition: transform 0.3s ease; /* Smooth transition duration and easing */
    }

</style>

@section('title')
    Home
@endsection

@section('content')
    @livewire('header', ['navigations' => $navigations])
    {!! $renderedHtmlComponents !!}
    {{--    <h3>This will be your subdomain : <b>{{ $domain }}</b></h3>--}}
@endsection
