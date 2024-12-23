<?php

namespace App\Http\Requests\Trip;

use App\Enums\SellingType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DateStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'bufferDuration'                          => ['nullable', Rule::in('day', 'hour')],
            'bufferTime'                              => ['nullable', 'integer', 'min:0', 'max:23'],
            'dates.*.startingDate'                    => ['required', 'date_format:Y-m-d'],
            'dates.*.totalPax'                        => ['nullable', 'integer'],
            'dates.*.pricing'                         => ['required', 'array'],
            'dates.*.pricing.*.sellingPrice'          => ['required', 'numeric', 'min:0'],
            'dates.*.pricing.*.sellingType'           => ['required', 'string', Rule::in(SellingType::toArray())],
            'dates.*.pricing.*.for'                   => ['required', 'string'],
            'dates.*.pricing.*.crossedPrice'          => ['nullable', 'numeric', 'min:0'],
            'dates.*.pricing.*.isSellingPriceChanged' => ['required', 'boolean'],
            'dates.*.pricing.*.discounts.*.min'       => ['required', 'integer', 'min:1'],
            'dates.*.pricing.*.discounts.*.max'       => ['nullable', 'integer', 'min:2'],
            'dates.*.pricing.*.discounts.*.amount'    => ['nullable', 'numeric', 'min:0'],
            'dates.*.enableRepeat'                    => ['required', 'boolean'],
            'dates.*.repeatIn'                        => ['nullable', 'string'],
            'dates.*.repeatSpecific'                  => ['nullable', 'array'],
            'dates.*.repeatUntil'                     => ['nullable', 'date_format:Y-m-d', 'after:dates.*.startingDate']
        ];
    }

    public function attributes(): array
    {
        return [
            'bufferDuration'                          => 'buffer duration',
            'bufferTime'                              => 'buffer time',
            'dates.*.startingDate'                    => 'starting date',
            'dates.*.totalPax'                        => 'no of pax',
            'dates.*.pricing'                         => 'pricing',
            'dates.*.pricing.*.sellingPrice'          => 'selling price',
            'dates.*.pricing.*.sellingType'           => 'selling type',
            'dates.*.pricing.*.for'                   => 'price category',
            'dates.*.pricing.*.crossedPrice'          => 'crossed price',
            'dates.*.pricing.*.isSellingPriceChanged' => 'discount changed',
            'dates.*.pricing.*.discounts.*.min'       => 'minimum number of person',
            'dates.*.pricing.*.discounts.*.max'       => 'maximum number of person',
            'dates.*.pricing.*.discounts.*.amount'    => 'amount',
            'dates.*.enableRepeat'                    => 'enable repeat',
            'dates.*.repeatIn'                        => 'repeat in',
            'dates.*.repeatSpecific'                  => 'week',
            'dates.*.repeatUntil'                     => 'repeat until'
        ];
    }
}
