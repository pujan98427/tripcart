<div class="">
    <style>
        .remove-spin-button::-webkit-outer-spin-button,
        .remove-spin-button::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .remove-spin-button[type="number"] {
            -moz-appearance: textfield;
        }
    </style>
    <form class="mt-6 space-y-4 md:space-y-6">
        @if ($errors)
            @foreach ($errors as $error)
                @if (
                    !str_contains($error, 'person.') &&
                        !str_contains($error, 'category') &&
                        !str_contains($error, 'accommodation') &&
                        !str_contains($error, 'terms'))
                    <span class="text-red-500 error-element block">{{ $error }}</span>
                @endif
            @endforeach
        @endif
        <input
                type="hidden"
                name="travelerSize"
                form="checkout-form"
                value="{{ count($travellers) }}"
            />
        @foreach ($travellers as $traveller_index => $traveller)
            <div class="space-y-4 md:space-y-6">
                <h4 class="text-tc_lg inline-flex items-center gap-2">
                    {{ $translations['Traveler'] }} {{ $loop->iteration }}
                    <span>
                    @if($loop->index === 0)
                        ({{ $translations['Lead Traveler'] }})
                    {{-- @else --}}
                        {{-- ({{ $traveller=='Adult' ? $translations['Adult'] : ($traveller=='Child' ? $translations['Child'] : $traveller) }}) --}}
                    @endif
                    </span>
                </h4>
                <input id="category-{{ $traveller_index }}" type="hidden" name="person[{{ $loop->index }}][category]" form="checkout-form" value="{{ $traveller }}"/>
                <div class="">
                    <label class="font-semibold text-tc_sm">{{ $translations['Full Name'] }} <span
                            class="text-alert-red">*</span></label>
                    <div class="flex gap-4 items-center flex-col sm:flex-row mt-3">

                        <select id="title-{{ $traveller_index }}"
                            class=" sm:max-w-[120px] sass-ui text-tc_sm border-2 h-14 border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded"
                            name="person[{{ $loop->index }}][honorific]" form="checkout-form" required />
                        <option value=''>{{ $translations['Title'] }}</option>
                        <option
                            {{ isset($oldData['person'][$loop->index]['honorific']) && $oldData['person'][$loop->index]['honorific'] == 'Mr.' ? 'selected' : '' }}
                            value='Mr.'>{{ $translations['Mr.'] }}</option>
                        <option
                            {{ isset($oldData['person'][$loop->index]['honorific']) && $oldData['person'][$loop->index]['honorific'] == 'Ms.' ? 'selected' : '' }}
                            value='Ms.'>{{ $translations['Ms.'] }}</option>
                        <option
                            {{ isset($oldData['person'][$loop->index]['honorific']) && $oldData['person'][$loop->index]['honorific'] == 'Mrs.' ? 'selected' : '' }}
                            value='Mrs.'>{{ $translations['Mrs.'] }}</option>
                        <option
                            {{ isset($oldData['person'][$loop->index]['honorific']) && $oldData['person'][$loop->index]['honorific'] == 'Miss' ? 'selected' : '' }}
                            value='Miss'>{{ $translations['Miss'] }}</option>

                        </select>
                        <input id="first-name-{{ $traveller_index }}" placeholder="{{ $translations['First Name'] }}"
                            type="text" name="person[{{ $loop->index }}][firstName]" form="checkout-form" required
                            value="{{ $oldData['person'][$loop->index]['firstName'] ?? '' }}"
                            class="rounded  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm pl-4" />
                        <input id="last-name-{{ $traveller_index }}" placeholder="{{ $translations['Last Name'] }}"
                            type="text" name="person[{{ $loop->index }}][lastName]" form="checkout-form" required
                            value="{{ $oldData['person'][$loop->index]['lastName'] ?? '' }}"
                            class="rounded  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm pl-4" />

                    </div>
                    @if ($errors)
                        @foreach ($errors as $error)
                            @if (str_contains($error, "person.$traveller_index.honorific"))
                                <span class="text-alert-red error-element text-tc_xs flex items-start my-2">
                                    <span class="inline-block mr-2 align-middle">
                                        <x-svgs.ErrorSvg />
                                    </span>
                                    <span
                                        class="error-message-label">{{ ucfirst(str_replace("person.$traveller_index.honorific", 'Honorific', $error)) }}</span>
                                </span>
                            @elseif (str_contains($error, "person.$traveller_index.firstName"))
                                <span class="text-alert-red error-element text-tc_xs flex items-start my-2">
                                    <span class="inline-block mr-2 align-middle">
                                        <x-svgs.ErrorSvg />
                                    </span>
                                    <span
                                        class="error-message-label">{{ ucfirst(str_replace("person.$traveller_index.firstName", 'First name', $error)) }}</span>
                                </span>
                            @elseif (str_contains($error, "person.$traveller_index.lastName"))
                                <span class="text-alert-red error-element text-tc_xs flex items-start my-2">
                                    <span class="inline-block mr-2 align-middle">
                                        <x-svgs.ErrorSvg />
                                    </span>
                                    <span
                                        class="error-message-label">{{ ucfirst(str_replace("person.$traveller_index.lastName", 'Last name', $error)) }}</span>
                                </span>
                            @endif
                        @endforeach
                    @endif
                    <x-validationError props="title-{{ $traveller_index }}" />

                    <x-validationError props="first-name-{{ $traveller_index }}" />

                    <x-validationError props="last-name-{{ $traveller_index }}" />
                </div>
                @if ($loop->index == 0)
                    <div class="flex gap-4 md:gap-6 flex-col md:flex-row">
                        <div class="space-y-3 flex-1">
                            <label class="font-semibold text-tc_sm">{{ $translations['Email Address'] }} <span
                                    class="text-alert-red">*</span></label>
                            <input id="email-{{ $traveller_index }}"
                                placeholder="{{ $translations['Email Address'] }}" type="email"
                                name="person[{{ $loop->index }}][email]" form="checkout-form" required
                                wire:change="setLeadEmail($event.target.value)"
                                value="{{ $oldData['person'][$loop->index]['email'] ?? '' }}"
                                class="rounded  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] w-full text-tc_sm text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] pl-4" />
                            <x-validationError props="email-{{ $traveller_index }}" />
                            @if ($errors)
                                @foreach ($errors as $error)
                                    @if (str_contains($error, "person.$traveller_index.email"))
                                        <span class="text-alert-red error-element text-tc_xs flex items-start my-2">
                                            <span class="inline-block mr-2 align-middle">
                                                <x-svgs.ErrorSvg />
                                            </span>
                                            <span
                                                class="error-message-label">{{ ucfirst(str_replace("person.$traveller_index.email", 'Email', $error)) }}</span>
                                        </span>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="space-y-3 flex-1">
                            <label class="font-semibold text-tc_sm">{{ $translations['Phone Number'] }} <span
                                    class="text-alert-red">*</span></label>
                            <input id="phone-{{ $traveller_index }}" placeholder="+1 1234567890" type="tel"
                                name="person[{{ $loop->index }}][phone]" form="checkout-form" required
                                value="{{ $oldData['person'][$loop->index]['phone'] ?? '' }}"
                                class="rounded  remove-spin-button shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] w-full text-tc_sm text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] pl-4" />
                            <x-validationError props="phone-{{ $traveller_index }}" />
                            @if ($errors)
                                @foreach ($errors as $error)
                                    @if (str_contains($error, "person.$traveller_index.phone"))
                                        <span class="text-alert-red error-element text-tc_xs flex items-start my-2">
                                            <span class="inline-block mr-2 align-middle">
                                                <x-svgs.ErrorSvg />
                                            </span>
                                            <span
                                                class="error-message-label">{{ ucfirst(str_replace("person.$traveller_index.phone", 'Phone', $error)) }}</span>
                                        </span>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endif
                <div class="flex gap-6 flex-col md:flex-row">
                    <div class="space-y-3 flex-1">
                        <label class="font-semibold text-tc_sm">{{ $translations['Date of Birth'] }} <span
                                class="text-alert-red">*</span></label>
                        <div class="flex gap-4 items-center mt-3">
                            <input id="dob-day-{{ $traveller_index }}" placeholder="{{ $translations['DD'] }}"
                                type="number" name="person[{{ $loop->index }}][dob_day]" form="checkout-form"
                                max="31" min="1" required
                                value="{{ $oldData['person'][$loop->index]['dob_day'] ?? '' }}"
                                class="rounded  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] w-full text-tc_sm text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] pl-4" />

                            <input id="dob-month-{{ $traveller_index }}" placeholder="{{ $translations['MM'] }}"
                                type="number" name="person[{{ $loop->index }}][dob_month]" form="checkout-form"
                                max="12" min="1" required
                                value="{{ $oldData['person'][$loop->index]['dob_month'] ?? '' }}"
                                class="rounded  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] w-full text-tc_sm text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] pl-4" />
                            <input id="dob-year-{{ $traveller_index }}" placeholder="{{ $translations['YYYY'] }}"
                                type="number" name="person[{{ $loop->index }}][dob_year]" form="checkout-form"
                                required min="1900" max="{{ $currentyear }}"
                                value="{{ $oldData['person'][$loop->index]['dob_year'] ?? '' }}"
                                class="rounded  shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] w-full text-tc_sm text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] pl-4" />
                        </div>
                        @if ($errors)
                            @foreach ($errors as $error)
                                @if (str_contains($error, "person.$traveller_index.dob_day"))
                                    <span class="text-alert-red error-element text-tc_xs flex items-start my-2">
                                        <span class="inline-block mr-2 align-middle">
                                            <x-svgs.ErrorSvg />
                                        </span>
                                        <span
                                            class="error-message-label">{{ ucfirst(str_replace("person.$traveller_index.dob_day", 'Day of birth', $error)) }}</span>
                                    </span>
                                @elseif (str_contains($error, "person.$traveller_index.dob_month"))
                                    <span class="text-alert-red error-element text-tc_xs flex items-start my-2">
                                        <span class="inline-block mr-2 align-middle">
                                            <x-svgs.ErrorSvg />
                                        </span>
                                        <span
                                            class="error-message-label">{{ ucfirst(str_replace("person.$traveller_index.dob_month", 'Month of birth', $error)) }}</span>
                                    </span>
                                @elseif (str_contains($error, "person.$traveller_index.dob_year"))
                                    <span class="text-alert-red error-element text-tc_xs flex items-start my-2">
                                        <span class="inline-block mr-2 align-middle">
                                            <x-svgs.ErrorSvg />
                                        </span>
                                        <span
                                            class="error-message-label">{{ ucfirst(str_replace("person.$traveller_index.dob_year", 'Year of birth', $error)) }}</span>
                                    </span>
                                @elseif (str_contains($error, "person.$traveller_index.dob_date"))
                                    <span class="text-alert-red error-element text-tc_xs flex items-start my-2">
                                        <span class="inline-block mr-2 align-middle">
                                            <x-svgs.ErrorSvg />
                                        </span>
                                        <span
                                            class="error-message-label">{{ ucfirst(str_replace("person.$traveller_index.dob_date", 'Date of birth', $error)) }}</span>
                                    </span>
                                @endif
                            @endforeach
                        @endif
                        <x-validationError props="dob-day-{{ $traveller_index }}" />
                        <x-validationError props="dob-month-{{ $traveller_index }}" />
                        <x-validationError props="dob-year-{{ $traveller_index }}" />

                    </div>

                    <div class="space-y-3 flex-1">
                        <label class="font-semibold text-tc_sm">{{ $translations['Nationality'] }} <span
                                class="text-alert-red">*</span></label>

                        <select id="nationality-{{ $traveller_index }}"
                            class=" sass-ui text-[16px] border-2 h-14 border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded"
                            name='person[{{ $loop->index }}][nationality]' form="checkout-form" required>
                            <option value=''>{{ $translations['Select Nationality'] }}</option>

                            @foreach ($_nationalities as $nationality)
                                <option
                                    {{ (isset($oldData['person'][$loop->parent->index]['nationality']) && $oldData['person'][$loop->parent->index]['nationality'] == $nationality) ? 'selected' : '' }}>
                                    {{ $nationality }}</option>
                            @endforeach
                        </select>
                        <x-validationError props="nationality-{{ $traveller_index }}" />
                        @if ($errors)
                            @foreach ($errors as $error)
                                @if (str_contains($error, "person.$traveller_index.nationality"))
                                    <span class="text-alert-red error-element text-tc_xs flex items-start my-2">
                                        <span class="inline-block mr-2 align-middle">
                                            <x-svgs.ErrorSvg />
                                        </span>
                                        <span
                                            class="error-message-label">{{ ucfirst(str_replace("person.$traveller_index.nationality", 'Nationality', $error)) }}</span>
                                    </span>
                                @endif
                            @endforeach
                        @endif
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

<script>
    setTimeout(() => {
        const firstErrorLabel = document.querySelector('.error-message-label');
        if (firstErrorLabel && firstErrorLabel.textContent.trim() !== "") {
            firstErrorLabel.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
            const inputField = firstErrorLabel.closest('div').querySelector('input, select, textarea');
            if (inputField) {
                inputField.focus();
            }
        }
    }, 500);
</script>
