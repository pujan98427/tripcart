@extends('layouts.master')
@section('title')
    Posts
@endsection

@section('content')
    <div class="shadow-11">
        @livewire('header', ['navigations' => $navigations])
    </div>
    <div class="container-1320 mx-auto">
        @if ($breadcrumb_settings['enabled'])
            <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings" />
        @endif
        <div class="pt-10 pb-10 lg:pt-14 lg:pb-24 ">
            <h2 class="text-6xl text-center">Posts</h2>
            <p class="text-center max-w-[864px] mx-auto mt-4">Welcome to the gateway of unforgettable journeys! Discover a
                curated selection of meticulously crafted tour packages designed to fulfill every traveler's wanderlust
                dreams.</p>
        </div>

    </div>
    <div class="container-1320 mx-auto">
        
    </div>
    <div class="md:mt-16 mt-6 text-center">
        <div class="loader w-20 text-[rgb(var(--primary-color-100))] mx-auto"></div>
        <div class="loader-text mx-auto mt-5"></div>
    </div>
@endsection
