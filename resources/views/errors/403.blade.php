@extends('layouts.master')

@section('title')
    Checkout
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
                <img src="/images/403.png" alt="">
                <p class="text-[rgb(var(--primary-color-100))] text-xl font-medium">Oops!</p>
                <h2 class="text-6xl mt-2 ">Page Not Found</h2>
                <p class="text-lg text-base-80 mt-4">Sorry, the page you are looking for doesn't exist or has been moved. Try searching our site:</p>
                <div class="max-w-[332px] mx-auto mt-6">
                   
                    <x-button link="true" class="px-4 py-3.5 block" href="https://example.com">
                        BACK TO HOMEPAGE
                    </x-button>
                </div>
    
            </div>
            {{-- <div class="max-w-[620px] mx-auto mt-16 px-5">
                <form  class="relative w-full" >
                    <div class="">
                        <input
                            class="h-[60px] text-sm shadow-1 rounded-lg py-3 border-2 border-[rgb(var(--base-color-30))] w-full pr-3.5 pl-[38px] inline-block placeholder-base-50"
                            type="search"
                            name="search"
                            placeholder="Search keywords"
                        />
                       <span class="absolute top-5 left-4 text-[rgb(var(--base-color-50))] hover:text-[rgb(var(--primary-color-100))]">
                           <x-svgs.SearchSvg />
                        </span> 

                    </div>
                    
                    <div class="absolute top-2 right-2">
                        <button
                            type="button"
                            class="  group rounded-lg   text-[rgb(var(--white-color))]    font-medium transition-all  bg-gradient-custom   py-2 px-6 "
                        >
                            Search 
                        </button>
    
                    </div>
                </form>
            </div> --}}
        </div>
        
    </div>

    <x-footer />
</div>
@endsection
