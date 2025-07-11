@props([
    "travellers",
    "translations",
])

@foreach ($travellers as $index => $traveller)
<div class="mt-6">
    <h2
        class="text-tc_lg my-6 px-4 py-2.5 rounded-lg bg-[rgb(var(--base-color-10))]"
    >
        {{ $translations["Traveler"] }}
        {{ $index + 1 }}

        @if (isset($traveller->email) || $index === 0)
            ({{ $translations["Lead Traveler"] }})
        {{-- @elseif (isset($traveller->category) && isset($traveller->category->label)) --}}
            {{-- ({{ $traveller->category->label == "Adult" ? $translations["Adult"] : ($traveller->category->label == "Child" ? $translations["Child"] : $traveller->category->label) }}) --}}
        @endif
    </h2>

    <div class="mt-6">
        @if (!isset($traveller->is_dynamic_traveller) || !$traveller->is_dynamic_traveller)
            <div class="grid grid-cols-2 gap-x-6">
                @if (isset($traveller->honorific) || (isset($traveller->full_name) && !empty($traveller->full_name)))
                    <div class="mb-6">
                        <span
                            class="text-tc_sm text-[rgb(var(--base-color-70))]"
                        >
                            {{ $translations["Full Name"] }}:
                        </span>
                        <strong
                            class="font-semibold block text-tc_sm text-[rgb(var(--base-color-90))]"
                        >
                            {{ isset($traveller->honorific) ? $translations[$traveller->honorific] : "" }}
                            {{ isset($traveller->full_name) ? $traveller->full_name : "" }}
                        </strong>
                    </div>
                @endif

                @if (isset($traveller->email) && $traveller->email)
                    <div class="mb-6">
                        <span
                            class="text-tc_sm text-[rgb(var(--base-color-70))]"
                        >
                            {{ $translations["Email Address"] }}:
                        </span>
                        <strong
                            class="font-semibold block text-tc_sm text-[rgb(var(--base-color-90))]"
                        >
                            {{ $traveller->email }}
                        </strong>
                    </div>
                @endif

                @if (isset($traveller->phone) && $traveller->phone)
                    <div class="mb-6">
                        <span
                            class="text-tc_sm text-[rgb(var(--base-color-70))]"
                        >
                            {{ $translations["Phone"] }}:
                        </span>
                        <strong
                            class="font-semibold text-tc_sm text-[rgb(var(--base-color-90))] block"
                        >
                            {{ $traveller->phone }}
                        </strong>
                    </div>
                @endif

                @if (isset($traveller->nationality) && $traveller->nationality)
                    <div class="mb-6">
                        <span
                            class="text-tc_sm text-[rgb(var(--base-color-70))]"
                        >
                            {{ $translations["Nationality"] }}:
                        </span>
                        <strong
                            class="font-semibold text-tc_sm text-[rgb(var(--base-color-90))] block"
                        >
                            {{ $traveller->nationality }}
                        </strong>
                    </div>
                @endif

                @if (isset($traveller->dob) && $traveller->dob)
                    <div class="mb-6">
                        <span
                            class="text-tc_sm text-[rgb(var(--base-color-70))]"
                        >
                            {{ $translations["Date of Birth"] }}:
                        </span>
                        <strong
                            class="font-semibold block text-tc_sm text-[rgb(var(--base-color-90))]"
                        >
                            {{ $traveller->dob->format("j") }}
                            {{ $translations[$traveller->dob->format("M")] }},
                            {{ $traveller->dob->format("Y") }}
                        </strong>
                    </div>
                @endif
            </div>
        @else
            @php
                $flattenedFields = mapCustomTravellerInfo($traveller) ?? [];
            @endphp

            <div class="grid grid-cols-2 gap-x-6 mt-2">
                @foreach ($flattenedFields as $fieldIndex => $field)
                    @if (isset($field["groupLabel"]) && ($fieldIndex === 0 || !isset($flattenedFields[$fieldIndex - 1]["groupLabel"]) || $flattenedFields[$fieldIndex - 1]["groupLabel"] !== $field["groupLabel"]))
                        <div class="col-span-2">
                            <span
                                class="text-tc_sm text-[rgb(var(--base-color-70))] font-semibold block"
                            >
                                {{ $field["groupLabel"] }}:
                            </span>
                        </div>
                    @endif
                    <div class="mb-6">

                        @if ($field["label"])
                            <span
                                class="text-tc_sm text-[rgb(var(--base-color-70))]"
                            >
                                {{ $field["label"] }}:
                            </span>
                        @endif

                        <strong
                            class="font-semibold block text-tc_sm text-[rgb(var(--base-color-90))]"
                        >
                            @php
                                $value = $field["value"] ?? '';
                            @endphp
                            {{ is_array($value) ? implode(', ', $value) : $value }}
                        </strong>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endforeach
