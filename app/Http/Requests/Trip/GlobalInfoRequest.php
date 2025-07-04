<?php

namespace App\Http\Requests\Trip;

use App\Models\TripInfo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GlobalInfoRequest extends FormRequest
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
            'infos.*.name' => [
                'required',
                'string',
                'max:255',
                'min:2',
                Rule::unique('custom_trip_infos')->where(function ($query) {
                    $query->whereNull('slug')->where('user_id', auth()->id());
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
            'infos.*.slug' => ['nullable', 'string', 'max:255', 'min:2'],
            'infos.*.icon' => ['nullable', 'string', 'max:255', 'min:1'],
            'infos.*.status' => ['nullable', 'boolean'],
            'infos.*.show_in_trip_list' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'infos.*.name' => 'name',
            'infos.*.slug' => 'link',
            'infos.*.icon' => 'icon',
            'infos.*.status' => 'status',
            'infos.*.show_in_trip_list' => 'show in trip list',
        ];
    }
}
