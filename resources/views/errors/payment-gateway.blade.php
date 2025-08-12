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
                <p class="text-[rgb(var(--primary-color-100))] text-tc_lg font-medium">Payment Error</p>
                <h2 class="text-tc_5xl mt-2 ">Payment Didn't Go Through</h2>
                <p class="mt-4">We couldn’t process your payment. Your booking isn’t confirmed yet. Please reach out to your tour operator to complete it.</p>
                <p class="mt-4">Please try again later.</p>
                <div class="max-w-[332px] mx-auto mt-6">
                    <x-button link="true" class="text-tc_sm px-4 py-3.5 block" href="{{ url()->previous() }}">
                        Contact My Tour Operator
                    </x-button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
