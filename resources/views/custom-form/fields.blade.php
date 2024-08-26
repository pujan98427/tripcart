<form action="{{ secure_url(route("page.form")) }}" class="custom_form" method="POST" id="CustomForm{{ $id }}">
    @csrf
    <input type="hidden" name="custom_form_id" value="{{ $id }}" />
    <div class="flex gap-4">
        <div class="flex-1   space-y-6">
            @foreach ($formData["form_fields"] as $field)
                @if ($field["is_active"])
                    <div>
                        <div class="">
                            <label class="text-tc_xs font-semibold text-base-100">
                                {{ $field["label"] }}
                            </label>
                            @if ($field["is_required"])
                                <span class="text-alert-red ml-0.5 text-tc_xs">*</span>
                            @endif
                        </div>
                        @if (in_array($field['type']['id'], ["text", "email", "number", "phone"]))
                            <input type="{{ $field['type']['id'] }}" value="{{ old($field["slug"]) }}" placeholder="{{ $field["placeholder"] }}" class="w-full mt-2 rounded-lg shadow-1 h-11 border border-base-30 text-base-100 placeholder-base-40 text-tc_xs py-2.5 px-4" name="{{ $field["slug"] }}"/>
                        @endif

                        @if ($field['type']['id'] === "textarea")
                            <textarea class="w-full mt-2 border text-tc_xs placeholder:text-base-40 border-base-30 rounded-lg small-scroll shadow-1 py-2.5 px-4 resize-none min-h-[80px]"  placeholder="{{ $field["placeholder"] }}" name="{{ $field["slug"] }}">{{ old($field["slug"]) }}</textarea>

                        @endif

                        @if ($field['type']['id'] == "radio")
                            <div class="flex items-center gap-4 mt-4 flex-wrap">
                                @foreach ($field["options"] as $option)
                                    <span class="inline-flex items-center gap-1.5">
                                    <input type="radio" name="{{ $field["slug"] }}" id="{{ $field["slug"] }}" value="{{ $option["label"] }}" {{ old($field["slug"]) == $option["label"] ? "checked" : "" }} class="h-5 w-5 cursor-pointer align-middle accent-[rgb(var(--primary-color-100))] radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"/>
                                    <label for="{{ $field["slug"] }}" class="inline-block cursor-pointer text-tc_xs font-medium text-base-100">
                                        {{ $option["label"] }}
                                    </label>
                                </span>
                                @endforeach
                            </div>
                        @endif

                        @if ($field['type']['id'] == "checkbox")
                            <div class="flex items-center gap-4 mt-4 flex-wrap">
                                @foreach ($field["options"] as $option)
                                    <div class="inline-flex items-center">
                                    <span class="inline-flex items-center">
                                        <input class="hidden simple-checkbox" type="checkbox" name="{{ $field["slug"] }}[]" value="{{ $option["label"] }}" id="{{ $option["label"] }}" {{ old($field["slug"]) == $option["label"] ? "checked" : "" }}/>
                                        <label for="{{ $option["label"] }}" class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                    </span>
                                        <label for="{{ $option["label"] }}" class="text-base-100 ml-3 font-medium text-tc_xs cursor-pointer">
                                            {{ $option["label"] }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if ($field['type']['id'] == "select")
                            <select
                                class="sass-ui mt-2 text-tc_xs border border-base-30 pl-4 py-[7px] pr-8 w-full rounded-lg"
                                name="{{ $field["slug"] }}"
                            >
                                <option value="">
                                    Select {{ $field["label"] }}
                                </option>
                                @foreach ($field["options"] as $option)
                                    <option value="{{ $option["label"] }}" {{ old($field["slug"]) == $option["label"] ? "selected" : "" }}>
                                        {{ $option["label"] }}
                                    </option>
                                @endforeach
                            </select>
                        @endif

                        @include("frontend.partials.error_message", ["field" => $field["slug"]])
                    </div>
                @endif
            @endforeach
            @include('frontend.partials.error_message', ['field' => 'g-recaptcha-response'])
            @if ($recaptchaVersion == "v2-checkbox")
                <div class="g-recaptcha" data-size="inline" data-sitekey="{{$siteKey}}"></div>
            @endif
            <button x-data={spinner:false} @if ($recaptchaVersion == "v3" || $recaptchaVersion == "v2-invisible") data-sitekey="{{$siteKey}}" data-callback='onSubmit{{$id}}' @endif @click='spinner=true' class="g-recaptcha bg-primary-100 p-5 inline-flex items-center gap-2 text-white text-tc_xs font-semibold py-3 rounded-lg">
                {{ in_array(Route::currentRouteName(), ['trip.detail']) ? 'Send the Question' : 'Submit' }} <span x-show="spinner"> <x-svgs.SpinnerSvg /> </span>
            </button>
        </div>
    </div>
</form>
