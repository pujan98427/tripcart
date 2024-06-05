<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tripcart - Welcome</title>
    @vite('resources/scss/app.scss')
</head>

<body>
    <div class="fixed z-[9999] top-0 left-0 bottom-0 right-0">
        <div class="flex justify-center relative z-1 items-center h-full w-full p-4">
            <div
                class="bg-white relative rounded-2xl py-10 px-8 max-w-[824px] small-scroll w-full max-h-screen overflow-y-auto">

                <div class="flex gap-4 justify-between">
                    <div class="flex items-center gap-4">
                        <figure>
                            <img src="{{ asset('images/travelLogo.svg') }}" alt="" />
                        </figure>
                        <div class="site-name">
                            <h2 class="text-2xl text-primary-500">
                                Tripcart
                            </h2>
                            <p class="mt-1">hello@tripcart.com</p>
                        </div>
                    </div>
                    <div class="text-right space-y-1">
                        <p>Digital Thrive Labs Inc.</p>
                        <p>10905 Bornedale Drive</p>
                        <p>Adelphi, MD, 20783, US</p>
                    </div>
                </div>
                <div class="bg-light-grey flex justify-between items-center p-8 mt-6 rounded-2xl">
                    <div class="space-y-1 font-medium">
                        <p>Invoice Number: {{ $invoice['id'] }}</p>
                        <p>Issued Date: {{ $invoice['issued_at'] }}</p>
                    </div>
                    <div class="space-y-1 text-right">
                        <h3 class="text-xl">{{ $invoice['company'] }}</h3>
                        <p class="font-medium">
                            {{ $invoice['billing_address']['line'] }}
                        </p>
                        <p class="font-medium">
                            {{ $invoice['billing_address']['city'] }},
                            {{ $invoice['billing_address']['state'] }}
                            {{ $invoice['billing_address']['postal_code'] }}
                        </p>
                        <p class="font-medium">{{ $invoice['email'] }}</p>
                    </div>
                </div>
                <div class="text-left bg-white border-t border-light shadow-1 mt-8 rounded-2xl ">
                    <table class=" rounded-lg w-full">
                        <thead>
                            <tr class="bg-base-150 text-base-500 border-b font-medium border-light text-sm">
                                <th class="px-6 py-3">Plan</th>
                                <th class="px-6 py-3 border-b">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                class="even:bg-base-150 border-b text-sm text-base-500 border-light last:border-b-0 rounded-2xl">
                                <td class="px-6 py-3">
                                    <span class="line-clamp-1">{{ $invoice['plan']['title'] }}</span>
                                </td>
                                <td class="px-6 py-3 font-medium">
                                    {{ $invoice['plan']['unit_price'] }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-8 text-right max-w-[276px] ml-auto">
                    <div class="flex items-center gap-4 justify-between text-base-500">
                        <span>Sub Total:</span>
                        <span>{{ $invoice['plan']['subtotal'] }}</span>
                    </div>
                    <div class="flex items-center gap-4 justify-between text-base-500 mt-1">
                        <span class="text-base-200">Total Discount</span>
                        <span>-{{ $invoice['plan']['discount'] }}</span>
                    </div>
                    <div class="flex items-center gap-4 justify-between text-base-500 mt-1">
                        <span class="text-base-200">Total Tax</span>
                        <span>{{ $invoice['plan']['tax'] }}</span>
                    </div>
                    <div class="separator my-4 border-t border-light"></div>
                    <div class="flex items-center gap-4 justify-between text-base-500">
                        <span class="text-base-200">Total Amount</span>
                        <span class="font-bold">{{ $invoice['plan']['total'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>