@php($formId = "CustomForm" .(isset($soldOutForm)?$soldOutForm:''). ($customFormFields->first() ? $customFormFields->first()->custom_form_id : \Illuminate\Support\Str::random(5)))
@if (app()->environment("production"))
    @php($url = str_replace("http://", "https://", route("page.form")))
@else
    @php($url = route("page.form"))
@endif
<style>
    .g-recaptcha + div:empty {
        display: none;
    }
    @media (max-width: 400px) {
        .g-recaptcha >div {
            width: 100% !important;
        }
        .g-recaptcha iframe {
            width: 100% !important;
        }
    }
</style>
<form
    action="{{ $url }}"
    class="custom_form"
    method="POST"
    id="{{ $formId }}"
>
    @csrf
    <input
        type="hidden"
        name="custom_form_id"
        value="{{ $customFormFields->first() ? $customFormFields->first()->custom_form_id : null }}"
    />
    <div class="flex gap-4 pb-4">
        <div class="flex-1 p-4  md:p-8 bg-base-10 rounded-lg border border-base-30 space-y-4 md:space-y-6">
            @foreach ($customFormFields as $field)
                <div>
                    <div class="">
                        <label class="text-tc_xs font-semibold text-base-100">
                            {{ $field->label }}
                        </label>
                        @if ($field->is_required)
                            <span class="text-alert-red ml-0.5 text-tc_xs">
                                *
                            </span>
                        @endif
                    </div>
                    @if (in_array($field->type, ["text", "email", "number", "phone"]))
                        <input
                            type="{{ $field->type }}"
                            value="{{ old($field->slug??'') }}"
                            placeholder="{{ $field->placeholder }}"
                            class="w-full mt-2 rounded shadow-1 h-11 border border-base-30 text-base-100 placeholder-base-40 text-tc_xs py-2.5 px-4"
                            name="{{ $field->slug }}"
                            @if ($field->is_required)
                                required
                            @endif
                        />
                    @endif

                    @if ($field->type === "textarea")
                        <textarea
                            class="w-full mt-2 border text-tc_xs placeholder:text-base-40 border-base-30 rounded small-scroll shadow-1 py-2.5 px-4 resize-none min-h-[80px]"
                            placeholder="{{ $field->placeholder }}"
                            name="{{ $field->slug }}"
                            @if ($field->is_required)
                                required
                            @endif
                        >
{{ old($field->slug??'') }}</textarea
                        >
                    @endif

                    @if ($field->type == "radio")
                        <div class="flex items-center gap-4 mt-4 flex-wrap">
                            @foreach ($field->options as $option)
                                <span class="inline-flex items-center gap-1.5">
                                    <input
                                        type="radio"
                                        name="{{ $field->slug }}"
                                        id="{{ $field->slug }}"
                                        value="{{ dataVal($option,'label') }}"
                                        {{ old($field->slug??'') == dataVal($option,'label') ? "checked" : "" }}
                                        class="h-5 w-5 cursor-pointer align-middle accent-[rgb(var(--primary-color-100))] radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"
                                        @if ($field->is_required)
                                            required
                                        @endif
                                    />
                                    <label
                                        for="{{ $field->slug }}"
                                        class="inline-block cursor-pointer text-tc_xs font-medium text-base-100"
                                    >
                                        {{ dataVal($option,'label') }}
                                    </label>
                                </span>
                            @endforeach
                        </div>
                    @endif

                    @if ($field->type == "checkbox")
                        <div class="flex items-center gap-4 mt-4 flex-wrap">
                            @foreach ($field->options as $option)
                                <div class="inline-flex items-center">
                                    <span class="inline-flex items-center">
                                        <input
                                            class="hidden simple-checkbox"
                                            type="checkbox"
                                            name="{{ $field->slug }}[]"
                                            value="{{ dataVal($option,'label') }}"
                                            id="{{ dataVal($option,'label') }}"
                                            {{ old($field->slug??'') == dataVal($option,'label') ? "checked" : "" }}
                                        />
                                        <label
                                            for="{{ dataVal($option,'label') }}"
                                            class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                        ></label>
                                    </span>
                                    <label
                                        for="{{ dataVal($option,'label') }}"
                                        class="text-base-100 ml-3 font-medium text-tc_xs cursor-pointer"
                                    >
                                        {{ dataVal($option,'label') }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($field->type == "select")
                        <select
                            class="sass-ui mt-2 text-tc_xs border text-base-100 border-base-30 pl-4 py-[10px] pr-8 w-full rounded"
                            name="{{ $field->slug }}"
                            @if ($field->is_required)
                                required
                            @endif
                        >
                            <option value="">
                                Select {{ $field->label }}
                            </option>
                            @foreach ($field->options as $option)
                                <option
                                    value="{{ dataVal($option,'label') }}"
                                    {{ old($field->slug??'') == dataVal($option,'label') ? "selected" : "" }}
                                >
                                    {{ dataVal($option,'label') }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                    @if(isset($field->description) && $field->description)
                        <p class="text-tc_xxs text-base-60 mt-1">
                            {{ $field->description }}
                        </p>
                    @endif
                    @include("frontend.partials.error_message", ["field" => $field->slug])
                </div>
            @endforeach

            @if ($renderForFrontend)
                @include("frontend.partials.error_message", ["field" => "g-recaptcha-response"])
                @if ($recaptchaVersion == "v2-checkbox")
                    <div
                        class="g-recaptcha overflow-auto"
                        data-size="inline"
                        data-sitekey="{{ $siteKey }}"
                        data-form-id="recaptcha{{ $formId }}"
                    ></div>
                @endif

                <button
                    x-data="{ spinner: false }"
                    @if ($recaptchaVersion == "v3" || $recaptchaVersion == "v2-invisible")
                        data-sitekey="{{ $siteKey }}"
                        data-callback='onSubmit{{ $formId }}'
                        data-form-id="recaptcha{{ $formId }}"
                    @endif
                    @submit.prevent="
                        spinner = true;
                        $el.closest('form').submit();
                    "
                    class="{{ $recaptchaVersion ? "g-recaptcha" : "" }} py-3 px-6 tour-btn inline-flex items-center gap-3 text-center leading-4 group rounded-lg border-2 font-medium transition-all text-tc_sm text-[rgb(var(--white-color))] bg-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))]"
                >
                    {{ $button_label??'Submit' }}
                    <span x-show="spinner">
                        <x-svgs.SpinnerSvg />
                    </span>
                </button>
            @endif
        </div>
    </div>
</form>
