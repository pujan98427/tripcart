<div class="">
    <form class="mt-6 space-y-4 md:space-y-6">
        @foreach ($travellers as $traveller)
            <div class="space-y-4 md:space-y-6">
                <h4 class="text-2xl inline-flex items-center gap-4">
                    Traveller {{ $loop->iteration }}
                        <span>
                    @if($loop->index === 0)
                            (Lead Traveller)
                    @elseif($show_category)
                                ({{ $traveller}})
                    @else

                    @endif
                        </span>
                </h4>
                <div class="">
                    <label class="font-semibold ">Full Name <span class="text-alert-red">*</span></label>
                    <div class="flex gap-4 items-center mt-3">
                        <select
                                class=" max-w-[120px] sass-ui text-sm border-2 h-14 border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded-xl"
                                name="person[{{ $loop->index }}][honorific]" form="checkout-form" />
                        <option value=''>Title</option>
                        <option>Mr.</option>
                        <option>Mrs.</option>
                        <option>Ms.</option>
                        </select>
                        <input placeholder="First Name" type="text"
                               name="person[{{ $loop->index }}][firstName]"
                               form="checkout-form"
                               class="rounded-xl  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-sm pl-4" />
                        <input placeholder="Last Name" type="text"
                               name="person[{{ $loop->index }}][lastName]"
                               form="checkout-form"
                               class="rounded-xl  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-sm pl-4" />
                    </div>
                </div>
                @if ($traveller === $this->primary_category && $loop->index == 0)
                    <div class="flex gap-4 md:gap-6 flex-col md:flex-row">
                        <div class="space-y-3 flex-1">
                            <label class="font-semibold ">Email Address <span
                                        class="text-alert-red">*</span></label>
                            <input placeholder="Email Address" type="email"
                                   name="person[{{ $loop->index }}][email]"
                                   form="checkout-form"
                                   class="rounded-xl  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] w-full text-sm text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] pl-4" />
                        </div>
                        <div class="space-y-3 flex-1">
                            <label class="font-semibold ">Phone Number <span class="text-alert-red">*</span></label>
                            <input placeholder="+1 1234567890" type="text"
                                   name="person[{{ $loop->index }}][phone]"
                                   form="checkout-form"
                                   class="rounded-xl  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] w-full text-sm text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] pl-4" />
                        </div>
                    </div>
                @endif
                <div class="flex gap-6 flex-col md:flex-row">
                    <div class="space-y-3 flex-1">
                        <label class="font-semibold ">Date of Birth <span class="text-alert-red">*</span></label>
                        <div class="flex gap-4 items-center mt-3">
                            <input placeholder="DD" type="number"
                                   name="person[{{ $loop->index }}][dob_day]"
                                   form="checkout-form"
                                   max="31"
                                   class="rounded-xl  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] w-full text-sm text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] pl-4" />
                            <input placeholder="MM" type="number"
                                   name="person[{{ $loop->index }}][dob_month]"
                                   form="checkout-form"
                                   max="12"
                                   class="rounded-xl  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] w-full text-sm text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] pl-4" />
                            <input placeholder="YYYY" type="number"
                                   name="person[{{ $loop->index }}][dob_year]"
                                   form="checkout-form"
                                   class="rounded-xl  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] w-full text-sm text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] pl-4" />
                        </div>

                    </div>

                    <div class="space-y-3 flex-1">
                        <label class="font-semibold ">Nationality <span class="text-alert-red">*</span></label>

                        <select class=" sass-ui text-sm border-2 h-14 border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded-xl"
                                name='person[{{ $loop->index }}][nationality]' form="checkout-form">
                            <option value=''>Select Nationality</option>
                            @foreach($_nationalities as $nationality)
                                <option>{{$nationality}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            @if (!$loop->last)
                <div class="border-b border-[rgb(var(--base-color-30))] my-4  md:my-8">
                </div>

            @endif
        @endforeach
    </form>
</div>
