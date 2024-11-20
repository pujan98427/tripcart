@extends('stripe.layout')

@section('title', 'Already subscribed')

@section('content')
    <div class="max-w-[603px] w-full mx-auto shadow-4 bg-white p-8 rounded-xl ">
        <div class="text-center ">
            <svg class="inline-block width="66" height="66" viewBox="0 0 66 66" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <rect x="9" y="9" width="48" height="48" rx="24" fill="#12B76A"
                    fill-opacity="0.2" />
                <mask id="mask0_2165_8087" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="21" y="21"
                    width="24" height="24">
                    <rect x="21" y="21" width="24" height="24" fill="#D9D9D9" />
                </mask>
                <g mask="url(#mask0_2165_8087)">
                    <path
                        d="M31.32 38.52L39.78 30.06L38.1 28.38L31.32 35.16L27.9 31.74L26.22 33.42L31.32 38.52ZM33 45C31.34 45 29.78 44.685 28.32 44.055C26.86 43.425 25.59 42.57 24.51 41.49C23.43 40.41 22.575 39.14 21.945 37.68C21.315 36.22 21 34.66 21 33C21 31.34 21.315 29.78 21.945 28.32C22.575 26.86 23.43 25.59 24.51 24.51C25.59 23.43 26.86 22.575 28.32 21.945C29.78 21.315 31.34 21 33 21C34.66 21 36.22 21.315 37.68 21.945C39.14 22.575 40.41 23.43 41.49 24.51C42.57 25.59 43.425 26.86 44.055 28.32C44.685 29.78 45 31.34 45 33C45 34.66 44.685 36.22 44.055 37.68C43.425 39.14 42.57 40.41 41.49 41.49C40.41 42.57 39.14 43.425 37.68 44.055C36.22 44.685 34.66 45 33 45Z"
                        fill="#12B76A" />
                </g>
                <rect x="4.85714" y="4.85714" width="56.2857" height="56.2857" rx="28.1429" stroke="#12B76A"
                    stroke-opacity="0.08" stroke-width="8.28571" />
            </svg>
        </div>
        <span class='  block mt-6 font-medium text-center'>You have already subscribed to the
            {{ $subscribedPlan->title }}
            Plan.</span>
    </div>
    <div class="max-w-[603px] w-full text-center mt-8 mx-auto">
        <a href="{{ url('dashboard') }}"
            aria-label="link"
            class="rounded-lg border  shadow-1 inline-block max-w-[400px] align-middle border-primary-100 bg-primary-100 cursor-pointer text-white hover:bg-transparent hover:text-primary-100 w-full py-[15px] px-4 font-semibold">
            Return to Home
        </a>
    </div>
@endsection
