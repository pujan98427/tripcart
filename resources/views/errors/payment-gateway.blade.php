@extends('layouts.master', ['class' => 'error-402'])
@section('meta')
    @include('frontend.partials.meta-headers', ['section_title' => 'Payment Error'])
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
                <img loading="lazy" src="/images/402.png" alt="402" width="508" height="376">
                <p class="text-[rgb(var(--primary-color-100))] text-tc_lg font-medium">Opps!</p>
                <h2 class="text-tc_5xl mt-2 ">Trouble With This Payment </h2>
                <p class="mt-4">There’s a setup issue with this payment option. Please contact your tour operator so they can help you complete your booking.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
