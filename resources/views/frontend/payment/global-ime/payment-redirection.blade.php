<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no" />
    <title>Global IME Payment</title>
     @livewireStyles
    @vite("resources/scss/app.scss")
    @vite("resources/scss/frontend.scss")   
    <script defer="defer" src="https://minio.finpos.global/getpay-cdn/webcheckout/v5/bundle.js"></script>
    <style>
        .page-loader {
            width: 50px;
            aspect-ratio: 1;
            display: grid;
            color: #fff;
            background: radial-gradient(farthest-side, currentColor calc(100% - 6px), #0000 calc(100% - 5px) 0);
            -webkit-mask: radial-gradient(farthest-side, #0000 calc(100% - 13px), #000 calc(100% - 12px));
            border-radius: 50%;
            animation: l19 2s infinite linear;
        }

        .page-loader::before,
        .page-loader::after {
            content: "";
            grid-area: 1/1;
            background:
                linear-gradient(currentColor 0 0) center,
                linear-gradient(currentColor 0 0) center;
            background-size: 100% 10px, 10px 100%;
            background-repeat: no-repeat;
        }

        .page-loader::after {
            transform: rotate(45deg);
        }

        @keyframes l19 {
            100% {
                transform: rotate(1turn)
            }
        }
    </style>
</head>

<body>
    <div id="checkout" hidden></div>
<?php
    $sessionId = request('session_id');
    $sessionData = Session::get("global_ime_payment_options_$sessionId");
    $options = $sessionData['options'];
    $endpoint_url = request('endpoint_url');
?>
<div class="fixed z-[99999] bg-base-100/50   inset-0  items-center justify-center flex loader"
    x-transition:enter="transition ease-out duration-200" x-transition:enter-start="transform opacity-0 scale-95"
    x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75"
    x-transition:leave-start="transform opacity-100 scale-100"
    x-transition:leave-end="transform opacity-0 scale-95">
    <div class="page-loader"></div>
    
</div>

</body>

<script type="text/javascript">
    window.onload = function() {
        const options = @json($options);
        options.baseUrl = "{{ $endpoint_url }}";     
        function initializeGetPay(){
            options.onSuccess = function(options) {
                window.location.href = "{{ route('global-ime-payment-page', ['session_id' => $sessionId]) }}";
            }
            options.onError = function(error) {
                window.location.href = "{{ route('global-ime-no-route', ['session_id' => $sessionId]) }}";
            }
            const getpay = new GetPay(options)
            if (!crypto.randomUUID) {
                crypto.randomUUID = function () {
                    return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
                        const r = Math.random() * 16 | 0, v = c === 'x' ? r : (r & 0x3 | 0x8);
                        return v.toString(16);
                    });
                };
            }
            getpay.initialize()
        }
        document.getElementById('checkout').innerHTML = options;
        initializeGetPay();
    }
</script>

</html>