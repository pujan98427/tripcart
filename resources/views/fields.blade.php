<form action="" class="custom_form">
    <div class="flex gap-4">
        <div class="flex-1 px-6 py-4 space-y-6">
            @foreach($customFormFields as $field)
                <div>
                    <div class="">
                        <label class="text-sm font-semibold text-base-100"> {{ $field->label }} </label>
                        @if ($field->is_required)
                            <span class="ml-1.5 text-[12px] text-base-80 font-medium bg-base-20 inline-block py-0.5 px-2 rounded-2xl">Required</span>
                        @endif
                    </div>
                    @if(in_array($field->type, ['text', 'email', 'number', 'phone']))
                        <input type="{{ $field->type }}"
                               class="w-full mt-2 rounded-lg  shadow-1 h-11 border border-base-30 text-base-100 placeholder-base-40 text-sm py-2.5 px-4" />
                    @endif
                    @if($field->type === 'textarea')
                        <textarea
                                class="w-full mt-2 border text-sm placeholder:text-base-40 border-base-30 rounded-lg small-scroll shadow-1 py-2.5 px-4 resize-none min-h-[80px]"
                                placeholder="{{ $field->placeholder}}"></textarea>
                    @endif
                    @if($field->type == "radio")
                        <div class="flex items-center gap-4 mt-4">
                            @foreach($field->options as $option)
                                <span class="inline-flex items-center gap-1.5">
                        <input
                                type="radio"
                                name="{{$field->slug}}"
                                id="{{$field->slug}}"
                                value="{{$option->label}}"
                                class="h-5 w-5 cursor-pointer align-middle accent-[rgb(var(--primary-color-100))] radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"
                        />
                        <label
                                for="{{$field->slug}}"
                                class="inline-block cursor-pointer text-sm font-medium text-base-100"
                        >
                            {{ $option->label }}
                        </label>
                        </span>
                            @endforeach
                        </div>
                    @endif

                    @if ($field->type == 'checkbox')
                        <div class="flex items-center gap-4 mt-4">
                            @foreach($field->options as $option)
                                <div class="inline-flex items-center">
                            <span class="inline-flex items-center">
                                <input
                                        class="hidden simple-checkbox"
                                        type="checkbox"
                                        id="{{ $option->label }}"
                                />
                                <label
                                        for="{{ $option->label }}"
                                        class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                ></label>
                            </span>
                                    <label
                                            for="{{ $option->label }}"
                                            class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                    >
                                        {{ $option->label }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($field->type == 'select')
                        <select
                                class="sass-ui mt-2 text-sm border border-base-30 pl-4 py-[7px] pr-8 w-full rounded-lg">
                            <option value="">Select {{ $field->label }}</option>
                            @foreach($field->options as $option)
                                <option value="{{ $option->label }}">{{ $option->label }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>

            @endforeach
        </div>
    </div>
</form>