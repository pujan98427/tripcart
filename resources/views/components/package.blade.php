@push('styles')
<style>
    .package-content ul {
        list-style: none;
    }
    .package-content ul {
        margin-left: 0;
    }
    .package-content ul li {
        position: relative;
        padding-left: 24px;
    }
    .package-content ul li::before {
        background-color: #58c27d;
        -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='18' height='14' viewBox='0 0 18 14' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M17 1.91577L6 12.9158L1 7.91577' stroke='%2358C27D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
        mask-image: url("data:image/svg+xml,%3Csvg width='18' height='14' viewBox='0 0 18 14' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M17 1.91577L6 12.9158L1 7.91577' stroke='%2358C27D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
    }
    .package-content ul li::before {
        -webkit-mask-size: contain;
        mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        width: 14px;
        height: 14px;
        content: '';
        position: absolute;
        top: 16px;
        left: 0;
    }
    /* @media(min-width:767px){
       .package-content  ul li::before{
           top:10px;
       }
   }  */
</style>
@endpush

<h2 class="text-tc_4xl mb-8 package-main-title">Choose a Packages</h2>

<div
    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 package-container"
>
@for ($i = 0; $i < 3; $i++)
    <div class="border border-[rgba(var(--primary-color-100),0.08)] pb-4 rounded-lg">
        <h3
            class="text-tc_sm relative text-center font-semibold bg-[rgba(var(--primary-color-100),0.08)] package-title p-3 rounded-t-lg"
        >
            Budget Explorer
            
                <span class="bg-alert-yellow align-middle absolute text-white -top-[12px] left-4 uppercase text-tc_xxs px-3 py-1 rounded-full">Recommended</span>
            
        </h3>
        <div class="mt-4 px-4">
            @for ($i = 0; $i < 3; $i++)
                <div class="">
                    <span class="text-tc_xxs font-medium">From</span>
                    <del class="text-tc_sm text-alert-red">$1200</del>
                    <strong
                        class="text-tc_sm text-[rgb(var(--base-color-100))]"
                    >
                        $1,099 /Adult
                    </strong>
                </div>
            @endfor
        </div>
        <div
            class="border-t border-dashed border-[rgb(var(--base-color-20))] mt-4 mb-2"
        ></div>
        <div class="editor-content package-content">
            <ul class="text-tc_xs px-4">
                @for ($i = 0; $i < 3; $i++)
                    <li class="leading-[1.7]">
                        6 nights in Budget-friendly hotels
                    </li>
                @endfor
            </ul>
        </div>
    </div>
@endfor


</div>
<div class="mt-6">
    <div class="flex   border border-[rgb(var(--base-color-20))] p-2 rounded-2xl">
        <div class="max-w-[320px]">
            <figure class="rounded-xl ">
                <img class="rounded-xl h-[320px] w-full object-cover" src="https://placehold.co/600x400" alt="">
                
            </figure>
            <div class="mt-2">
                <figure class="flex items-center space-x-2 small-scroll overflow-x-auto">
                    <img class="rounded-lg  w-[74px] h-[74px] object-cover" src="https://placehold.co/100x100" alt="">
                    <img class="rounded-lg w-[74px] h-[74px object-cover" src="https://placehold.co/100x100" alt="">
                    <img class="rounded-lg w-[74px] h-[74px object-cover" src="https://placehold.co/100x100" alt="">
                    <img class="rounded-lg w-[74px] h-[74px object-cover" src="https://placehold.co/100x100" alt="">
                    <img class="rounded-lg w-[74px] h-[74px object-cover" src="https://placehold.co/100x100" alt="">
                </figure>
            </div>
        </div>
        <div class="flex-1 px-8 py-6">
            <h3 class="text-tc_xl font-semibold">Taxi + Hotel 3 Stars </h3>
            <div class="mt-2">
                <p>Experience comfort and convenience in our carefully selected 3-star hotels, perfect for travelers seeking quality accommodations without compromising on budget. These hotels offer well-appointed rooms with modern amenities, including comfortable bedding, en-suite bathrooms, air conditioning, free Wi-Fi, and flat-screen TVs.</p>
                <p class="mt-3">Enjoy daily breakfast, on-site dining options, and friendly customer service to make your stay pleasant. Located in prime areas, these hotels provide easy access to popular tourist attractions, local markets, and cultural sites, making them an ideal choice for both leisure and business travelers.</p>
            </div>
            <x-button class="mt-4 py-2.5 px-6">Choose a Date</x-button>
        </div>
    </div>
</div>
