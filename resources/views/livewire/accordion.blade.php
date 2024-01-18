<div class="">
    <div class="flex justify-between items-center gap-4 cursor-pointer" wire:click="$toggle('activeAccordion')">
        <p>{{$title}}</p>
        <span class="text-base-50 transition-all duration-300 ease-in-out"
            :class="activeAccordion ? 'rotate-0' : 'rotate-180'">
            <x-svgs.ChevronDownSvg />
        </span>
    </div>

    @if($activeAccordion)
        <div class="transition-all duration-300 ease-in-out">
            <p>{{$description}}</p>
        </div>
    @endif
</div>

@push('styles')
    <style>
        .itineraryAccordion .location-icon {
            &:after {
                @apply content-[''] absolute  top-1.5  lg:top-0.5 w-5 h-5 lg:w-6 lg:h-6 bg-center text-primary-100  bg-white  z-[1] -left-[49px] lg:-left-[51px];
                -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12 12.5C13.6569 12.5 15 11.1569 15 9.5C15 7.84315 13.6569 6.5 12 6.5C10.3431 6.5 9 7.84315 9 9.5C9 11.1569 10.3431 12.5 12 12.5Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M12 22C14 18 20 15.4183 20 10C20 5.58172 16.4183 2 12 2C7.58172 2 4 5.58172 4 10C4 15.4183 10 18 12 22Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
                mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12 12.5C13.6569 12.5 15 11.1569 15 9.5C15 7.84315 13.6569 6.5 12 6.5C10.3431 6.5 9 7.84315 9 9.5C9 11.1569 10.3431 12.5 12 12.5Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M12 22C14 18 20 15.4183 20 10C20 5.58172 16.4183 2 12 2C7.58172 2 4 5.58172 4 10C4 15.4183 10 18 12 22Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
                -webkit-mask-repeat: no-repeat;
                mask-repeat: no-repeat;
                -webkit-mask-size:contain;
                mask-size:contain;
            }
        }

        .itineraryAccordion .location-icon {
            @apply before:content-[''] before:absolute before:top-0 lg:before:-top-2.5 before:w-8  before:h-8 lg:before:w-12 lg:before:h-12 before:bg-center before:bg-no-repeat before:rounded-full before:bg-primary-100 before:bg-contain before:z-[1] before:-left-[55px] lg:before:-left-[63px];
        }
    </style>
@endpush
