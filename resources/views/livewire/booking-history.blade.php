<div class="">
    <template x-for="(booking,index) in 10">
        <div class="">
            <div class="bg-[rgb(var(--white-color))] booking-list-item">
                <div class="">
                    <div class="flex tablet-md:flex-row flex-col gap-6">
                        <div class="relative tablet-md:max-w-[321px] w-full">
                            <div
                                class="relative image-wrapper group z-[1] overflow-hidden"
                            >
                                <div
                                    class="relative rounded-2xl w-full overflow-hidden"
                                >
                                <figure
                                class="overflow-hidden rounded-2xl pt-[81%] w-full h-full"
                            >
                               
                                <img
                                    loading="lazy"
                                    src="/storage//NWRKYUwzc042SnVWdHh3cVFWS2FubGFrSUpoZE50Y0g4MlkvRmYvemZaaz0/ZarOUW9YgSf1kuckYPRqV2HGklyYSNCL9Pywb8bx.webp"
                                    class="rounded-2xl top-0 left-0 absolute align-top h-full object-cover block w-full"
                                    alt="shreyashka-maharjan-XWQK-9p53ts-unsplash"
                                    width="2524"
                                    height="1685"
                                />
                              
                            </figure>
                                   
                                   
                                </div>
                            </div>
                        </div>
        
                        <div
                            class="tablet-md:max-w-[651px] w-full flex-1 max-md:border-r-0 tablet-md:border-r border-[rgb(var(--base-color-20))] tablet-md:max-xl:pr-6 tablet-md:max-xl:mr-6 xl:pr-11 xl:mr-11 "
                        >
                            <h3 class="text-tc_2xl tour-title">
                                <a
                                    href="/tour/everest-base-camp-trek-see-the-majestic-mt-everest-1/"
                                    aria-label="link"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                >
                                    Enchanting Nepal’s Beauty and Thrilling Ghorepani
                                    Poon Hill Trek
                                </a>
                            </h3>
        
                            <div class="space-y-2 mt-4 tablet-md:max-w-[388px]">
                                <div
                                    class="flex tablet-md:gap-8 max-tablet-md:justify-between tablet-md:items-baseline dest-list text-tc_sm"
                                >
                                    <span class="tablet-md:max-xl:flex-[0_0_119px] xl:flex-[0_0_200px]">Departure:</span>
        
                                    <span class="font-semibold">December 18, 2024</span>
                                </div>
                                <div
                                    class="flex tablet-md:gap-8 max-tablet-md:justify-between tablet-md:items-baseline dest-list text-tc_sm"
                                >
                                    <span class=" tablet-md:max-xl:flex-[0_0_119px] xl:flex-[0_0_200px]">
                                        Booking Status:
                                    </span>
        
                                    <span class="font-semibold text-alert-yellow">
                                        Deposit Paid
                                    </span>
                                </div>
                                <div
                                    class="flex tablet-md:gap-8 max-tablet-md:justify-between tablet-md:items-baseline dest-list"
                                >
                                    <span class="tablet-md:max-xl:flex-[0_0_119px] xl:flex-[0_0_200px] text-tc_sm">
                                        Total:
                                    </span>
        
                                    <span
                                        class="font-semibold text-[rgb(var(--base-color-100))]"
                                    >
                                        $3,200
                                    </span>
                                </div>
                                <div
                                    class="flex tablet-md:gap-8 max-tablet-md:justify-between tablet-md:items-baseline dest-list text-tc_sm"
                                >
                                    <span class="tablet-md:max-xl:flex-[0_0_119px] xl:flex-[0_0_200px]">Deposit:</span>
        
                                    <span
                                        class="font-semibold text-[rgb(var(--base-color-100))]"
                                    >
                                        - $1,500
                                    </span>
                                </div>
                                <div
                                    class="flex tablet-md:gap-8 max-tablet-md:justify-between tablet-md:items-baseline dest-list text-tc_sm"
                                >
                                    <span class="tablet-md:max-xl:flex-[0_0_119px] xl:flex-[0_0_200px]">Amount Due:</span>
        
                                    <span
                                        class="font-semibold text-[rgb(var(--base-color-100))]"
                                    >
                                        $1,700
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="tablet-md:max-xl:max-w-[210px] xl:max-w-[270px]  w-full tablet-md:self-center">
                            <x-button
                                :outline="true"
                                class=" block py-2.5 tour-btn text-center"
                                link="true"
                                href=""
                            >
                                View Details
                            </x-button>
                        </div>
                    </div>
                </div>
              
            </div>
                <div x-show="index !== 9" class="border-dashed border-b border-[rgb(var(--base-color-30))] my-6"></div>
                {{-- remove above one and add this  @if(!$loop->last)
                <div class="border-dashed border-b border-[rgb(var(--base-color-30))] my-6"></div>
            @endif --}}
            
        </div>
        
    </template>
</div>
