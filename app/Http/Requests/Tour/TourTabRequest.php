<?php

namespace App\Http\Requests\Tour;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class TourTabRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        return [
            'tabs.*.name' => [
                'required',
                'string',
                'max:255',
                'min:2',
                Rule::unique('tour_tabs')->where(function ($query) {
                    $query->whereNull('slug')->where('agency_id', userAgency('id'));
                }),
                function ($attribute, $value, $fail) {
                    static $requestedNames = [];
                    if (in_array($value, $requestedNames)) {
                        $fail('The name already exists.');
                    } else {
                        array_push($requestedNames, $value);
                    }
                },
            ],
            'tabs.*.slug' => ['nullable', 'string', 'max:255', 'min:2'],
            'tabs.*.status' => ['nullable', 'boolean'],
            'tabs.*.order' => ['nullable', 'integer', 'min:1'],
            'tabs.*.target_id' => ['nullable', 'string', 'max:255', 'min:2'],
        ];
    }

    public function attributes(): array
    {
        return [
            'tabs.*.name' => 'name',
            'tabs.*.slug' => 'link',
            'tabs.*.order' => 'order',
            'tabs.*.status' => 'status',
            'tabs.*.target_id' => 'target_id',
        ];
    }
}
