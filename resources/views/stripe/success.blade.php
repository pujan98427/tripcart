@extends('stripe.layout')

@section('title', 'Stripe payment success')

@section('content')
    <div class="max-w-[603px] w-full mx-auto border shadow-4 bg-white border-base-30 p-8 rounded-xl ">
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
        <span class='  block mt-6 font-medium text-center'>Payment Success!</span>
        <h1 class="text-4xl mt-2 text-center">{{ $session['amount'] }}</h1>
        <div class="block border-t border-base-30 mt-6 mb-8"></div>
        <h3 class="  mb-6">Payment Details</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <p class="text-base-200 text-tc_xs font-medium">Payment Status</p>
                <p class="text-base-500 text-tc_xs font-medium">Success</p>
            </div>
            <div class="flex items-center justify-between">
                <p class="text-base-200 text-tc_xs font-medium">Payment Time</p>
                <p class="text-base-500 text-tc_xs font-medium">{{ $session['date'] }}</p>
            </div>
        </div>
        <div class="block border-t border-dashed border-base-30 mt-6 mb-8"></div>
        <div class="flex items-center justify-between">
            <p class="text-base-200 text-tc_xs font-medium">Total Payment</p>
            <p class="  font-semibold text-alert-green">{{ $session['amount'] }}</p>
        </div>
    </div>
    <div class="max-w-[603px] w-full mt-4 mx-auto border shadow-4  bg-white border-base-30 py-4 px-8 rounded-xl ">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="30" cy="30" r="30" fill="#F2F4F7" />
                    <path
                        d="M32 20.2695V24.4001C32 24.9601 32 25.2401 32.109 25.4541C32.2049 25.6422 32.3578 25.7952 32.546 25.8911C32.7599 26.0001 33.0399 26.0001 33.6 26.0001H37.7305M34 31H26M34 35H26M28 27H26M32 20H26.8C25.1198 20 24.2798 20 23.638 20.327C23.0735 20.6146 22.6146 21.0735 22.327 21.638C22 22.2798 22 23.1198 22 24.8V35.2C22 36.8802 22 37.7202 22.327 38.362C22.6146 38.9265 23.0735 39.3854 23.638 39.673C24.2798 40 25.1198 40 26.8 40H33.2C34.8802 40 35.7202 40 36.362 39.673C36.9265 39.3854 37.3854 38.9265 37.673 38.362C38 37.7202 38 36.8802 38 35.2V26L32 20Z"
                        stroke="#748494" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div class="">
                    <h2 class="  font-medium">Want To View Invoice?</h2>
                    <p class="text-base-200 text-tc_xs font-medium">Download The PDF</p>
                </div>
            </div>
            <a href="{{ url('account/payment-history') }}" aria-label="link" class="text-base-500 hover:text-primary-100">
                <svg width="12" height="22" viewBox="0 0 12 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1 21L11 11L1 1" stroke="currentcolor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </a>


        </div>
    </div>
    <div class="max-w-[603px] w-full text-center mt-8 mx-auto">
        <a href="{{ url('dashboard') }}"
            aria-label="link"
            class="rounded-lg border  shadow-1 inline-block max-w-[400px] align-middle border-primary-100 bg-primary-100 cursor-pointer text-white hover:bg-transparent hover:text-primary-100 w-full py-[15px] px-4 font-semibold">
            Return to Home
        </a>
    </div>
    <script>
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: "purchase",
            ecommerce: {
                currency: "USD",
                value: {{ floatval(str_replace([',','$'], '', $session['amount'])) }},
                transaction_id: "T_{{ $session['plan_id'] }}",
                items: [
                    {
                        item_id: "{{ $session['plan_id'] }}",
                        item_name: "{{ $session['plan_name'] }}",
                        currency: "USD",
                        price: {{ floatval(str_replace([',','$'], '', $session['amount'])) }},
                        quantity: 1
                    }
                ]
            }
        });
    </script>
@endsection
