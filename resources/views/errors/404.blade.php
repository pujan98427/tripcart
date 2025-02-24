@extends('layouts.master', ['class' => 'error-404'])
@section('meta')
    @include('frontend.partials.meta-headers', ['section_title' => '404'])
@endsection

@section('content')

@inject('navigations', 'App\Services\Navigations\InjectNavigation')
@php
    $menus = $navigations->menus();
@endphp
<div>
    @if (count($menus))
    <div class="border-b border-[rgb(var(--base-color-30))]">
        @livewire('header', ['navigations' => $menus])
    </div>
    @endif
    <div class="">
        <div class=" py-16 mx-auto text-center bg-cover bg-center" style="background-image:url(/images/background.png)" >
            <div class="max-w-[532px] mx-auto px-5">
                <img loading="lazy" src="/images/404.png" alt="404" width="508" height="376">
                <p class="text-[rgb(var(--primary-color-100))] text-tc_lg font-medium">Oops!</p>
                <h2 class="text-tc_5xl mt-2 ">{{ $exception->getMessage() ?: 'Page Not Found' }}</h2>
                <p class="mt-4">Sorry, the page you are looking for doesn't exist or has been moved. Try searching our site:</p>
                <div class="max-w-[332px] mx-auto mt-6">
                    <x-button link="true" class="text-tc_sm px-4 py-3.5 block" href="{{ url('/') }}">
                        BACK TO HOMEPAGE
                    </x-button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
