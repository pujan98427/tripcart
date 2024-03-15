<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        color: #111322;
        font-family: "Inter", sans-serif;
    }

    .max-w-\[590px\] {
        max-width: 590px;
    }

    .mx-auto {
        margin-left: auto;
        margin-right: auto;
    }

    .bg-primary-10 {
        --tw-bg-opacity: 1;
        background-color: rgb(242 247 252 / var(--tw-bg-opacity));
    }
    .no-underline {
        text-decoration-line: none;
    }
    .px-4 {
        padding-left: 1rem
            /* 16px */
        ;
        padding-right: 1rem
            /* 16px */
        ;
    }

    .p-8 {
        padding: 2rem
            /* 32px */
        ;
    }

    .px-6 {
        padding-left: 1.5rem
            /* 24px */
        ;
        padding-right: 1.5rem
            /* 24px */
        ;
    }

    .py-8 {
        padding-top: 2rem
            /* 32px */
        ;
        padding-bottom: 2rem
            /* 32px */
        ;
    }

    .p-4 {
        padding: 1rem
            /* 16px */
        ;
    }

    img {
        max-width: 100%;
    }

    .max-w-\[211px\] {
        max-width: 211px;
    }

    .w-full {
        width: 100%;
    }

    .mt-6 {
        margin-top: 1.5rem
            /* 24px */
        ;
    }

    .mb-8 {
        margin-bottom: 2rem
            /* 32px */
        ;
    }

    .mt-4 {
        margin-top: 1rem
            /* 16px */
        ;
    }

    .mt-5 {
        margin-top: 1.25rem
            /* 20px */
        ;
    }
    .my-6 {
        margin-top: 1.5rem/* 24px */;
        margin-bottom: 1.5rem/* 24px */;
    }

    .mb-6 {
        margin-bottom: 1.5rem
            /* 24px */
        ;
    }

    .my-0 {
        margin-top: 0px;
        margin-bottom: 0px;
    }

    .my-8 {
        margin-top: 2rem
            /* 32px */
        ;
        margin-bottom: 2rem
            /* 32px */
        ;
    }

    .mt-1 {
        margin-top: 0.25rem
            /* 4px */
        ;
    }

    .mt-2 {
        margin-top: 0.5rem
            /* 8px */
        ;
    }

    .mt-3 {
        margin-top: 0.75rem ;
    }

    .bg-[rgb(var(--white-color))] {
        background-color: #ffff;
    }

    strong {
        font-weight: 600;
    }

    .rounded-2xl {
        border-radius: 1rem
            /* 16px */
        ;
    }

    .text-center {
        text-align: center;
    }
    .text-right {
        text-align: right;
    }

    .block {
        display: block;
    }

    .text-base-30 {
        color: #DCDFEA;
    }

    .text-base-70 {
        color: #4A5578;
    }

    .text-base-90 {
        color: #30374F;
    }

    hr {
        border: 0;
        border-top: 1px solid #DCDFEA;
    }

    .text-6xl {
        font-size: clamp(1.75rem
                /* 28px */
                , 0.7896rem
                /* 12.6336px */
                + 2.0033vw, 2.5rem
                /* 40px */
            );
        line-height: 1.4;
    }

    .text-2xl {
        font-size: clamp(1.25rem
                /* 20px */
                , calc(1.25rem
                    /* 20px */
                    + ((1vw - 7.68px) * 0.1736)), 1.375rem
                /* 22px */
            );
        line-height: 1.2;
    }

    .text-lg {
        font-size: 1.125rem
            /* 18px */
        ;
        line-height: 1.6;
    }

    .text-xl {
        font-size: 1.25rem
            /* 20px */
        ;
        line-height: 1.6;
    }
    .mr-3 {
        margin-right: 0.75rem/* 12px */;
    }

    .space-y-4> :not([hidden])~ :not([hidden]) {
        --tw-space-y-reverse: 0;
        margin-top: calc(1rem
                /* 16px */
                * calc(1 - var(--tw-space-y-reverse)));
        margin-bottom: calc(1rem
                /* 16px */
                * var(--tw-space-y-reverse));
    }

    .space-y-6> :not([hidden])~ :not([hidden]) {
        --tw-space-y-reverse: 0;
        margin-top: calc(1.5rem
                /* 24px */
                * calc(1 - var(--tw-space-y-reverse)));
        margin-bottom: calc(1.5rem
                /* 24px */
                * var(--tw-space-y-reverse));
    }
    .space-x-6 > :not([hidden]) ~ :not([hidden]) {
        --tw-space-x-reverse: 0;
        margin-right: calc(1.5rem/* 24px */ * var(--tw-space-x-reverse));
        margin-left: calc(1.5rem/* 24px */ * calc(1 - var(--tw-space-x-reverse)));
    }
    .flex {
        display: flex;
    }

    .text-alert-green {
        color: #12B76A;
    }

    .rounded-lg {
        border-radius: 0.5rem;
    }

    .leading-\[1\.5\] {
        line-height: 1.5;
    }

    .text-[rgb(var(--primary-color-100))] {
        color: #2A85FF;
    }

    .py-2\.5 {
        padding-top: 0.625rem
            /* 10px */
        ;
        padding-bottom: 0.625rem
            /* 10px */
        ;
    }

    .font-medium {
        font-weight: 500;
    }

    .transition-all {
        transition-property: all;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 150ms;
    }

    .list-leave-active {
        position: absolute;
    }

    .bg-gradient-custom {
        background:
            linear-gradient(rgba(0, 0, 0, 0), rgba(42, 133, 255, 1)),
            linear-gradient(rgba(42, 133, 255, 1), rgba(42, 133, 255, 1));
    }

    .bg-gradient-custom:hover {
        background:
            linear-gradient(rgba(0, 0, 0, 0.2), rgba(42, 133, 255, 1)),
            linear-gradient(rgba(42, 133, 255, 1), rgba(42, 133, 255, 1));
    }

    .border-0 {
        border-width: 0px;
    }

    .text-[rgb(var(--white-color))] {
        color: #ffff;
    }
    .w-2\/4 {
        width: 50%;
    }
</style>
<div class="max-w-[590px] mx-auto p-8  bg-primary-10">
    <figure class="max-w-[211px] mx-auto my-0 ">
        <img class="w-full" src="/images/TravelSassLogoMain.svg" alt="">
    </figure>
    <div class="bg-[rgb(var(--white-color))] py-8 px-6 rounded-2xl mt-6">
        <strong class="text-center block">Dear Pujan Chapagain</strong>
        <p class="text-center mt-4">
            We're thrilled to share the excitement with you as your upcoming adventure is officially booked! 🎉 Get
            ready for an incredible journey filled with unforgettable moments and breathtaking experiences.
        </p>
        <p class="text-center mt-4">Cheers !</p>
        <hr class=" mt-5 mb-6">
        <strong class="text-6xl block text-center">Booking Confirmed!</strong>
        <p class="text-lg mt-2 text-center">Order Number #hsdhasdhisis</p>
        <hr class="mt-6 mb-8">
        <strong class="text-xl text-center block my-8">Payment Summary:</strong>
        <div class="space-y-4">
            <div class="flex ">
                <p class="w-2/4 ">
                    Base Price
                    <span class="block text-base-70 mt-1">1 Travelers (Adult) x US$500</span>
                    <span class="block text-base-70 mt-1">1 Travelers (Child) x US$600</span>
                </p>
                <strong class="text-base-90 w-2/4 text-right">US$1100</strong>
            </div>
            <div class="flex  justify-between">
                <p class="w-2/4  ">
                    Extra services
                    <span class="block text-base-70 mt-1">2 Private Taxi x US$200</span>
                    <span class="block text-base-70 mt-1">1 3-4 Star upgrade x US$300</span>
                </p>
                <strong class=" text-base-90 w-2/4 text-right">US$500</strong>
            </div>
            <div class="flex  text-alert-green ">
                <p class=" w-2/4  ">Discount</p>
                <strong class=" w-2/4 text-right">- US$200</strong>
            </div>
            <div class="flex text-lg bg-primary-10 rounded-lg p-4">
                <strong class="w-2/4 ">Total Price</strong>
                <strong class="w-2/4 text-right">US$1400</strong>
            </div>
            <div class="flex  text-lg px-4">
                <strong class="w-2/4 ">Deposit Today:</strong>
                <strong class="w-2/4 text-right">US$ 1,200</strong>
            </div>
        </div>
        <hr class="mt-6 mb-8">

        <strong class="text-xl text-center block mb-6">Booking Details:</strong>
        <div class="space-y-4">
            <div class="flex  ">
                <p class="text-base-70 w-2/4 leading-[1.5] flex">
                    <span class=" mr-3 ">
                        <svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M16.5 8.33335H1.5M12.3333 1.66669V5.00002M5.66667 1.66669V5.00002M7.75 11.6667L9 10.8334V15M7.95833 15H10.0417M5.5 18.3334H12.5C13.9001 18.3334 14.6002 18.3334 15.135 18.0609C15.6054 17.8212 15.9878 17.4387 16.2275 16.9683C16.5 16.4335 16.5 15.7335 16.5 14.3334V7.33335C16.5 5.93322 16.5 5.23316 16.2275 4.69838C15.9878 4.22797 15.6054 3.84552 15.135 3.60584C14.6002 3.33335 13.9001 3.33335 12.5 3.33335H5.5C4.09987 3.33335 3.3998 3.33335 2.86502 3.60584C2.39462 3.84552 2.01217 4.22797 1.77248 4.69838C1.5 5.23316 1.5 5.93322 1.5 7.33335V14.3334C1.5 15.7335 1.5 16.4335 1.77248 16.9683C2.01217 17.4387 2.39462 17.8212 2.86502 18.0609C3.3998 18.3334 4.09987 18.3334 5.5 18.3334Z"
                                stroke="currentcolor" stroke-width="1.67" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </span>
                    Date of Booking:
                </p>
                <p class="text-lg w-2/4 text-right">5th April 2024</p>
            </div>
            <div class="flex  justify-between">
                <p class="text-base-70 w-2/4 leading-[1.5] flex">
                    <span class="  mr-3">
                        <svg width="16" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M5.50016 7.75L7.16683 9.41667L10.9168 5.66667M14.6668 16.5V5.5C14.6668 4.09987 14.6668 3.3998 14.3943 2.86502C14.1547 2.39462 13.7722 2.01217 13.3018 1.77248C12.767 1.5 12.067 1.5 10.6668 1.5H5.3335C3.93336 1.5 3.2333 1.5 2.69852 1.77248C2.22811 2.01217 1.84566 2.39462 1.60598 2.86502C1.3335 3.3998 1.3335 4.09987 1.3335 5.5V16.5L3.62516 14.8333L5.7085 16.5L8.00016 14.8333L10.2918 16.5L12.3752 14.8333L14.6668 16.5Z"
                                stroke="currentcolor" stroke-width="1.67" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </span>
                    Total:
                </p>
                <p class="text-lg w-2/4 text-right">US$1400</p>
            </div>
            <div class="flex  justify-between">
                <p class="text-base-70 w-2/4 leading-[1.5] ">
                    <span class="  mr-3">
                        <svg width="20" height="14" viewBox="0 0 20 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M18.3332 5.33332H1.6665M9.1665 8.66666H4.99984M1.6665 3.83332L1.6665 10.1667C1.6665 11.1001 1.6665 11.5668 1.84816 11.9233C2.00795 12.2369 2.26292 12.4919 2.57652 12.6517C2.93304 12.8333 3.39975 12.8333 4.33317 12.8333L15.6665 12.8333C16.5999 12.8333 17.0666 12.8333 17.4232 12.6517C17.7368 12.4919 17.9917 12.2369 18.1515 11.9233C18.3332 11.5668 18.3332 11.1001 18.3332 10.1667V3.83332C18.3332 2.8999 18.3332 2.43319 18.1515 2.07667C17.9917 1.76307 17.7368 1.5081 17.4232 1.34831C17.0666 1.16666 16.5999 1.16666 15.6665 1.16666L4.33317 1.16666C3.39975 1.16666 2.93304 1.16666 2.57652 1.34831C2.26292 1.5081 2.00795 1.76307 1.84816 2.07667C1.6665 2.43319 1.6665 2.8999 1.6665 3.83332Z"
                                stroke="#4A5578" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    Payment Method:
                </p>
                <p class="text-lg w-2/4 text-right">Book Now Pay Later</p>
            </div>
        </div>
        <hr class="mt-6 mb-8">

        <strong class="text-xl  leading-[1.5]">
            Trip To EBC
        </strong>
        <div class="flex  mt-6">
            <div class="w-2/4 ">
                <span class="text-base-70 ">Starts on:</span>
                <strong class="mt-2  block">25th April 2024</strong>
                
            </div>
            <div class="text-right">
                <span class="inline-block text-[rgb(var(--primary-color-100))]">
                    <x-svgs.ArrowCircleRightSvg />
                </span>
            </div>
            <div class="w-2/4 text-right">
                <span>Ends on:</span>
                <strong class=" mt-2 block">30th April 2024</strong>
            </div>
        </div>

        <div class=" ">
            <hr class=" my-8 "></hr>
            <p><strong class="text-2xl">
                    Passenger 1:
                </strong>
                <span class="text-2xl">The leader</span>
            </p>
            <hr class="mt-4 mb-6"></hr>
            <div class="flex">
                <div class="w-2/4 space-y-6">
                    <div>
                        <span class="text-base-70 ">Full Name:</span>
                        <strong class=" block mt-2">Mr Pujan Chapagain</strong>
                    </div>
                    <div>
                        <span class="text-base-70 ">Phone:</span>
                        <strong class=" block mt-2">9841000111</strong>
                    </div>
                </div>
                <div class="w-2/4 t space-y-6">
                    <div>
                        <span class="text-base-70 ">Email Address:</span>
                        <strong class=" block mt-2">pujan.codewing@gmail.com</strong>
                    </div>
                    <div>
                        <span class="text-base-70 ">Nationality</span>
                        <strong class=" block mt-2">Nepeleses</strong>
                    </div>
                </div>
            </div>
            <hr class="my-6"></hr>
            <div class="text-center">
                <img class="" src="/images/newsletter-image.png" alt="">
                <strong class="text-lg text-center block mt-2"> Have questions or need assistance?</strong>
                <p class="text-center block mt-3">If you need any help whatsoever or just want to chat, our customer support team
                    is here to help.</p>
                <button
                    class="mt-4   text-center px-6 py-2.5 border-0  rounded-lg  text-[rgb(var(--white-color))]    font-medium transition-all  bg-gradient-custom">
                    Send Email</button>
                    <a href="" class="font-semibold mt-6 block text-[rgb(var(--primary-color-100))] no-underline">Following us?</a>
                    <div class="mt-6 space-x-6">
                        <a href="" class="inline-block" ><img src="/images/facebook.svg" alt=""></a>
                        <a href="" class="inline-block"><img src="/images/twitter.svg" alt=""></a>
                        <a href="" class="inline-block"><img src="/images/instagram.svg" alt=""></a>
                        <a href="" class="inline-block"><img src="/images/pinterest.svg" alt=""></a>
                    </div>
            </div>
            

        </div>

        <p class="text-center mt-6">Thanks,
            
        </p>
        <p class="text-center mt-2">
            {{ config('app.name') }}
        </p>
        
        
    </div>

</div>