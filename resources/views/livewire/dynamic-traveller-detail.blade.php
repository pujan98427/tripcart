<div class="">
    <style>
        .remove-spin-button::-webkit-outer-spin-button,
        .remove-spin-button::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .remove-spin-button[type='number'] {
            -moz-appearance: textfield;
        }

        @media (min-width: 768px) {
            .grid-cols-1:has(.initial-row-base-column)  {
                grid-template-columns: 120px 1fr 1fr;
            }
        }
    </style>
    @if ($isLoading && count($travellers) > 0)
        @include('components.checkout-loader')
    @else
        <div class="space-y-4 animate-pulse w-full" wire:loading>
            @include('components.checkout-loader',['grid' => true])
        </div>
    @endif
        <form class="mt-6 space-y-4 form-builder md:space-y-6" wire:loading.remove>
            <input
                type="hidden"
                name="traveller-category"
                form="checkout-form"
                value="{{ sha1("dynamic-traveller") }}"
            />
            <input
                type="hidden"
                name="travelerSize"
                form="checkout-form"
                value="{{ count($travellers) }}"
            />
        
            @if ($errors)
                @foreach ($errors as $error)
                    <span class="text-red-500 error-element block">{{ $error }}</span>
                @endforeach
            @endif
            @php
                // Always place Lead Traveler (index 0) at the top
                $loopTravelerData = $travellers;
                if(!(bool)$formData['additional_traveler_enabled']){
                    $loopTravelerData = $travellers?[$travellers[0]]:[];
                } else {
                    // If there are more than one traveller, ensure lead is first
                    if (is_array($loopTravelerData) && count($loopTravelerData) > 1) {
                        $lead = $loopTravelerData[0];
                        $others = array_slice($loopTravelerData, 1);
                        $loopTravelerData = array_merge([$lead], $others);
                    }
                }
            @endphp
            @foreach ($loopTravelerData as $traveller_index => $traveller)
                @php
                    $travellerFormFields =
                        $traveller_index == 0
                            ? $formData["lead_travelers"]
                            : $formData["additional_travelers"];
                @endphp

                <div class="space-y-4 md:space-y-6" wire:key="traveller-{{ $traveller_index }}">
                    <h4 class="text-tc_lg traveller-title inline-flex items-center gap-2">
                        {{ $translations['traveler'] }} {{ $loop->iteration }}
                        <span>
                            @if ($traveller_index === 0)
                                ({{ $translations['lead-traveler'] }})
                            {{-- @else --}}
                                {{-- ({{ $traveller == "Adult" ? $translations['adult'] : ($traveller == "Child" ? $translations['child'] : $traveller) }}) --}}
                            @endif
                        </span>
                    </h4>
                    <input
                        id="category-{{ $traveller_index }}"
                        type="hidden"
                        name="person[{{ $traveller_index }}][category]"
                        form="checkout-form"
                        value="{{ $traveller }}"
                    />
                    @foreach ($travellerFormFields as $sectionIndex => $section)
                        <div class="" wire:key="section-{{ $traveller_index }}-{{ $sectionIndex }}">
                            {{-- group label --}}
                             @if (isset($section["groupLabel"]) && $section["groupLabel"])
                                 <label
                                     class="font-semibold group-label text-tc_sm block mb-2"
                                 >
                                     <span class="group-label-text">{{ $section["groupLabel"] }}</span>
                                     @php
                                         $hasRequiredField = collect($section["columns"])->contains(fn ($column) => collect($column["fields"])->contains(fn ($field) => $field["required"] ?? false));
                                     @endphp
     
                                     @if ($hasRequiredField)
                                         <span class="text-red-500 required-field">*</span>
                                     @endif
                                 </label>
                             @endif
                             <div
                                 class="grid-layout grid  grid-cols-1 md:grid-cols-{{ count($section["columns"]) }} gap-4"
                             >
                                 {{-- column start --}}
                                 @foreach ($section["columns"] as $column)
                                 <div class="">
                                     {{-- field start --}}
                                     @foreach ($column["fields"] as $field)
                                        
                                         <div class="form-group {{array_key_exists("class", $field) ? $field["class"] : ''}}" >
                                             {{-- label --}}
                                             @if (isset($field["label"]) && $field["label"] && $field["type"] !== "paragraph")
                                                 <label
                                                     for="{{ array_key_exists("name", $field) ? $field["name"] : 'text' }}-{{ $traveller_index }}"
                                                     class="font-semibold form-label input-label text-tc_sm block mb-1"
                                                 >
                                                     {{ $field["label"] }}
                                                     @if ($field["required"])
                                                         <span
                                                             class="text-red-500 required-field"
                                                         >
                                                             *
                                                         </span>
                                                     @endif
                                                 </label>
                                             @endif
      
                                             {{-- text , email, number, telephone --}}
                                             @if ($field["type"]=="tel")
                                                @php
                                                    $fieldName = "person[{$traveller_index}][" . (array_key_exists("name", $field) ? $field["name"] : 'text') . "]";
                                                    $phoneNumber = $oldData["person"][$traveller_index][array_key_exists("name", $field) ? $field["name"] : 'text'] ?? "";
                                                    $phoneNumberExp = explode(" ", $phoneNumber);
                                                    if (count($phoneNumberExp) == 1) {
                                                        $countryCode = "";
                                                        $phoneNumber = $phoneNumberExp[0];
                                                    } else {
                                                        $countryCode = $phoneNumberExp[0] ?? "";
                                                        $phoneNumber = $phoneNumberExp[1] ?? "";
                                                    }
                                                @endphp
                                                <div class="flex items-center ">
                                                    <input type="text" value="{{ $countryCode }}" id="country-code-{{ $fieldName }}" class="rounded-l border-r-0 shadow-1 max-w-[80px]  h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] focus:border-r-2 remove-spin-button transition-all duration-300 placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm pl-4 {{ $field["class"] ?? "" }}" placeholder="+1" field-name="{{ $fieldName }}" oninput="phoneNumberChange(this)"/>
                                                    <input type="number" value="{{ $phoneNumber }}" id="phone-number-{{ $fieldName }}" class="rounded-r shadow-1 input-field-{{ $field["type"] }} h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] remove-spin-button placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm pl-4 {{ $field["class"] ?? "" }}" 
                                                    placeholder="1234567890"
                                                    field-name="{{ $fieldName }}" oninput="phoneNumberChange(this)"/>
                                                    <input
                                                     form="checkout-form"
                                                     type="{{ $field["type"] }}"
                                                     id="{{ array_key_exists("name", $field) ? $field["name"] : 'text' }}-{{ $traveller_index }}"
                                                     data-validator="{{ array_key_exists("name", $field) ? $field["name"] : 'text' }}-{{ $traveller_index }}"
                                                     name="{{ $fieldName }}"
                                                     data-label="{{ $field["label"]??'' }}"
                                                     placeholder="{{ $field["placeholder"] }}"
                                                     value="{{ $oldData["person"][$traveller_index][array_key_exists("name", $field) ? $field["name"] : 'text'] ?? "" }}"
                                                     @if (isset($field['required']) && $field['required']) required @endif
                                                     @if (isset($field['disable']) && $field['disable']) disabled @endif
                                                     class="hidden"
                                                 />
                                                 </div>
                                            @elseif (in_array($field["type"], ["text", "email", "number"]) )
                                                 <input
                                                     form="checkout-form"
                                                     type="{{ $field["type"] }}"
                                                     id="{{ array_key_exists("name", $field) ? $field["name"] : 'text' }}-{{ $traveller_index }}"
                                                     data-validator="{{ array_key_exists("name", $field) ? $field["name"] : 'text' }}-{{ $traveller_index }}"
                                                     name="person[{{ $traveller_index }}][{{ array_key_exists("name", $field) ? $field["name"] : 'text' }}]"
                                                     data-label="{{ $field["label"]??'' }}"
                                                     placeholder="{{ $field["placeholder"] }}"
                                                     value="{{ $oldData["person"][$traveller_index][array_key_exists("name", $field) ? $field["name"] : 'text'] ?? "" }}"
                                                     @if (isset($field['required']) && $field['required']) required @endif
                                                     @if (isset($field['disable']) && $field['disable']) disabled @endif
                                                     class="rounded shadow-1 input-field-{{ $field["type"] }} h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm pl-4 {{ $field["class"] ?? "" }}"
                                                 />
                                                 {{-- select || country --}}
                                             @elseif ($field["type"] == "select" || $field["type"] == "country")
                                                 <select
                                                     form="checkout-form"
                                                     id="{{ array_key_exists("name", $field) ? $field["name"] : 'text' }}-{{ $traveller_index }}"
                                                     data-validator="{{ array_key_exists("name", $field) ? $field["name"] : 'text' }}-{{ $traveller_index }}"
                                                     name="person[{{ $traveller_index }}][{{ array_key_exists("name", $field) ? $field["name"] : 'text' }}]"
                                                     data-label="{{ $field["label"]??'' }}"
                                                     @if (isset($field['required']) && $field['required']) required @endif
                                                     @if (isset($field['disable']) && $field['disable']) disabled @endif
                                                     class="sass-ui select-field-{{$field["type"]}} text-[16px] border-2 h-14 border-[rgb(var(--base-color-30))] pl-4 py-2 pr-8 w-full rounded {{ $field["class"] ?? "" }}"
                                                 >
                                                     <option value="">
                                                         {{ $field["placeholder"] }}
                                                     </option>
                                                     @foreach ($field["type"] == "select" ? $field["options"] : $nationalities as $option)
                                                         <option
                                                             value="{{ $field["type"] == "select" ? $option["label"] : $option["name"] }}"
                                                             @if(($oldData['person'][$traveller_index][$field['name']] ?? '') == ($field['type'] == 'select' ? $option['label'] : $option['name'])) selected @endif
                                                         >
                                                             {{ $field["type"] == "select" ? $option["label"] : $option["name"] }}
                                                         </option>
                                                     @endforeach
                                                 </select>
      
                                                 {{-- date --}}
                                             @elseif ($field["type"] === "date")
                                             @php
                                             $date = "";
                                                if($field["name"] == "dob"){
                                                    if (
                                                        isset($oldData["person"][$traveller_index]["dob_year"]) &&
                                                        isset($oldData["person"][$traveller_index]["dob_month"]) &&
                                                        isset($oldData["person"][$traveller_index]["dob_day"])
                                                    ) {
                                                        $year = $oldData["person"][$traveller_index]["dob_year"];
                                                        $month = str_pad($oldData["person"][$traveller_index]["dob_month"], 2, '0', STR_PAD_LEFT);
                                                        $day = str_pad($oldData["person"][$traveller_index]["dob_day"], 2, '0', STR_PAD_LEFT);
                                                        $date = "{$year}-{$month}-{$day}";
                                                    }else{
                                                        $date = $oldData["person"][$traveller_index][array_key_exists("name", $field) ? $field["name"] : 'text'] ?? "";
                                                    }
                                                }else{
                                                    $date = $oldData["person"][$traveller_index][array_key_exists("name", $field) ? $field["name"] : 'text'] ?? "";
                                                }
                                             @endphp
                                                 <input
                                                     form="checkout-form"
                                                     type="date"
                                                     id="{{ array_key_exists("name", $field) ? $field["name"] : 'text' }}-{{ $traveller_index }}"
                                                     data-validator="{{ array_key_exists("name", $field) ? $field["name"] : 'text' }}-{{ $traveller_index }}"
                                                     name="person[{{ $traveller_index }}][{{ array_key_exists("name", $field) ? $field["name"] : 'text' }}]"
                                                     value="{{ $date }}"
                                                     data-label="{{ $field["label"]??'' }}"
                                                     @if (isset($field['required']) && $field['required']) required @endif
                                                     @if (isset($field['disable']) && $field['disable']) disabled @endif
                                                     class="rounded  input-field-{{ $field["type"] }} shadow-1 h-14 border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm px-4 {{ $field["class"] ?? "" }}"
                                                 />
      
                                                 {{-- textarea --}}
                                             @elseif ($field["type"] === "textarea")
                                                 <textarea
                                                     form="checkout-form"
                                                     id="{{ array_key_exists("name", $field) ? $field["name"] : 'textarea' }}-{{ $traveller_index }}"
                                                     data-validator="{{ array_key_exists("name", $field) ? $field["name"] : 'textarea' }}-{{ $traveller_index }}"
                                                     name="person[{{ $traveller_index }}][{{ array_key_exists("name", $field) ? $field["name"] : 'text' }}]"
                                                     placeholder="{{ $field["placeholder"] }}"
                                                     data-label="{{ $field["label"]??'' }}"
                                                     @if (isset($field['required']) && $field['required']) required @endif
                                                     @if (isset($field['disable']) && $field['disable']) disabled @endif
                                                     class="rounded input-field-{{ $field["type"] }} shadow-1 text-left block min-h-[100px] [field-sizing:content] border-2 border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-80))] placeholder-[rgba(var(--base-color-70),0.6)] w-full text-tc_sm py-2.5 px-4"4 {{ $field["class"] ?? "" }}"
                                                 >{{ $oldData["person"][$traveller_index][array_key_exists("name", $field) ? $field["name"] : 'text'] ?? "" }}</textarea>
      
                                                 {{-- radio --}}
                                             @elseif ($field["type"] === "radio")
                                                 <ul class="list-none radio-list">
                                                     @foreach ($field["options"] as $option_index => $option)
                                                         <li>
                                                             <span
                                                                 class="inline-flex gap-2 items-center"
                                                             >
                                                                 <label
                                                                     class="relative flex items-center rounded-full cursor-pointer"
                                                                 >
                                                                     <input
                                                                        form="checkout-form"
                                                                         type="radio"
                                                                         id="{{ array_key_exists("name", $field) ? $field["name"] : 'radio' }}-{{ $traveller_index }}-{{ $option_index }}"
                                                                         data-validator="{{ array_key_exists("name", $field) ? $field["name"] : 'radio' }}-{{ $traveller_index }}"
                                                                         name="person[{{ $traveller_index }}][{{ array_key_exists("name", $field) ? $field["name"] : 'radio' }}]"
                                                                         value="{{$option["label"]??''}}"
                                                                         data-label="{{ $field["label"]??'' }}"
                                                                         @if (isset($field['required']) && $field['required']) required @endif
                                                                         @if (isset($field['disable']) && $field['disable']) disabled @endif
                                                                         class="peer relative h-5 w-5 cursor-pointer appearance-none openInput radioUI rounded-full border border-base-30 text-[rgb(var(--primary-color-100))] transition-all checked:border-[rgb(var(--primary-color-100))]"
                                                                     />
                                                                     <span
                                                                         class="absolute text-[rgb(var(--primary-color-100))] h-3 w-3 transition-opacity bg-white pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 rounded-full peer-checked:bg-[rgb(var(--primary-color-100))]"
                                                                     ></span>
                                                                 </label>
                                                                 <label
                                                                     class="text-[rgb(var(--base-color-80))] radio-label text-tc_sm cursor-pointer"
                                                                         for="{{ array_key_exists("name", $field) ? $field["name"] : 'radio' }}-{{ $traveller_index }}-{{ $option_index }}"
                                                                     >
                                                                     {{ $option["label"] }}
                                                                 </label>
                                                             </span>
                                                         </li>
                                                     @endforeach
                                                 </ul>
                                                 {{-- checkbox --}}
                                             @elseif ($field["type"] === "checkbox")
                                                 <ul class="list-none checkbox-list">
                                                     @foreach ($field["options"] as $option_index => $option)
                                                         <li>
                                                             <span
                                                                 class="inline-flex gap-2 items-center"
                                                             >
                                                                 <span
                                                                     class="inline-flex items-center"
                                                                 >                                                                     
                                                                     <input
                                                                        form="checkout-form"
                                                                         type="checkbox"
                                                                         id="{{ array_key_exists("name", $field) ? $field["name"] : 'checkbox' }}-{{ $traveller_index }}-{{ $option_index }}"
                                                                         data-validator="{{ array_key_exists("name", $field) ? $field["name"] : 'checkbox' }}-{{ $traveller_index }}"
                                                                         name="person[{{ $traveller_index }}][{{ array_key_exists("name", $field) ? $field["name"] : 'checkbox' }}][]"
                                                                         value="{{$option['label']??''}}"
                                                                         data-label="{{ $field["label"]??'' }}"
                                                                         @if (isset($field['required']) && $field['required']) required @endif
                                                                         @if (isset($field['disable']) && $field['disable']) disabled @endif
                                                                         class="hidden simple-checkbox"
                                                                     />
                                                                     <label
                                                                         class="rounded border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] cursor-pointer w-5 h-5"
                                                                         for="{{ array_key_exists("name", $field) ? $field["name"] : 'checkbox' }}-{{ $traveller_index }}-{{ $option_index }}"
                                                                     ></label>
                                                                 </span>
                                                                 <label
                                                                     class="text-[rgb(var(--base-color-80))] checkbox-label text-tc_sm cursor-pointer"
                                                                         for="{{ array_key_exists("name", $field) ? $field["name"] : 'checkbox' }}-{{ $traveller_index }}-{{ $option_index }}"
                                                                     >
                                                                     {{ $option['label'] }}
                                                                 </label>
                                                             </span>
                                                         </li>
                                                     @endforeach
                                                 </ul>
      
                                                 {{-- form description --}}
                                             @elseif ($field["type"] === "paragraph" && $field["disable"] === false)
                                             <style>
                                                .description-field {
                                                    --fontSize: {{ isset($field["fontSize"]) ? $field["fontSize"] : '12' }}px;
                                                    --textColor: {{ isset($field["textColor"]) ? $field["textColor"] : '#7d89af' }};
                                                }
                                            </style>
                                                 <p class="text-[var(--textColor)] [font-size:var(--fontSize)] mt-1 description-field" >
                                                     {{ $field["description"] }}
                                                 </p>
                                             @endif
                                             @if ($errors)
                                             @foreach ($errors as $error)
                                                 @if (str_contains($error, "person.{$traveller_index}.{$field["name"]}"))
                                                     <span
                                                         class="text-alert-red error-element text-tc_xs flex items-start my-2"
                                                     >
                                                         <span
                                                             class="inline-block mr-2 align-middle"
                                                         >
                                                             <x-svgs.ErrorSvg />
                                                         </span>
                                                         <span
                                                             class="error-message-label"
                                                         >
                                                             {{ ucfirst(str_replace("person.{$traveller_index}.{$field["name"] }", $field["name"], $error)) }}
                                                         </span>
                                                     </span>
                                                 @endif
                                             @endforeach
                                            @endif
        
                                            <x-validationError props="{{ $field['name'] }}-{{ $traveller_index }}" />
                                         </div>
                                         
                                     @endforeach
                                 </div>
                                 @endforeach
                             </div>
                        </div>
                            
                        @endforeach
                    </div>
                    @if (! $loop->last)
                        <div
                            class="border-b border-[rgb(var(--base-color-30))] my-4 md:my-8"
                        ></div>
                    @endif
                @endforeach
        </form>        
</div>

<script>
    setTimeout(() => {
        const firstErrorLabel = document.querySelector('.error-message-label');
        if (firstErrorLabel && firstErrorLabel.textContent.trim() !== '') {
            firstErrorLabel.scrollIntoView({
                behavior: 'smooth',
                block: 'center',
            });
            const inputField = firstErrorLabel
                .closest('div')
                .querySelector('input, select, textarea');
            if (inputField) {
                inputField.focus();
            }
        }
    }, 500);
</script>
