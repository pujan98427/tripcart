@extends("layouts.checkout-master", ["class" => "trip-checkout-page"])
@section("title")
    Custom Payment
@endsection

@section("content")
    <div class="bg-base-20 min-h-full">
        @livewire("checkout-header")
        <div class="container-1200 pb-16 mx-auto mt-8" id="checkout-container">
            <h2 class="text-tc_4xl">{{ $paymentFlag }}</h2>
        </div>
    </div>
@endsection
