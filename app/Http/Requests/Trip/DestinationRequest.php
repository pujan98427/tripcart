<?php

namespace App\Http\Requests\Trip;

use App\Models\TripDestination;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DestinationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'slug'        => ['required', 'string', 'max:255', Rule::unique("trip_destinations")
                ->where("agency_id", userAgency("id"))
                ->ignore($this->destination, 'slug')],
            'parent_id'   => ['nullable', function ($attr, $val, $fail) {
                $parentDestination = TripDestination::with("parentDestination")->find($val);
                if (!$parentDestination) {
                    $fail('Parent destination not found');
                }
                if (!is_null($parentDestination->parentDestination)) {
                    $fail('Parent destination cannot have parent');
                }
            }],
            'description' => ['nullable', 'string'],
            'is_active'   => ['boolean'],
            'image'       => ['nullable'],
        ];
    }

    public function attributes(): array
    {
        return [
            'slug' => 'link',
        ];
    }
}
