<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAgencyNavigationRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name'                                => ['required', 'string', 'min:2', 'max:55'],
            'items'                               => ['required', 'array', 'min:1'],
            'items.*.name'                        => ['required', 'string', 'min:2', 'max:75'],
            'items.*.link'                        => ['nullable', 'string', 'min:1', 'max:145'],
            'items.*.gid'                         => ['nullable', 'string', 'min:2', 'max:225'],
            'items.*.custom_link'                 => ['nullable', 'regex:/^(#|https?:\/\/[^\s]+|[a-zA-Z0-9-]+\.[a-zA-Z]{2,})$/i'],
            'items.*.links'                       => ['array', 'min:0', 'max: 25'],
            'items.*.links.*.name'                => ['required', 'string', 'min:2', 'max:75'],
            'items.*.links.*.link'                => ['nullable', 'string', 'min:1', 'max:145'],
            'items.*.links.*.gid'                 => ['nullable', 'string', 'min:2', 'max:225'],
            'items.*.links.*.custom_link'         => ['nullable', 'regex:/^(#|https?:\/\/[^\s]+|[a-zA-Z0-9-]+\.[a-zA-Z]{2,})$/i'],
            'items.*.links.*.links'               => ['array', 'min:0', 'max: 25'],
            'items.*.links.*.links.*.name'        => ['required', 'string', 'min:2', 'max:75'],
            'items.*.links.*.links.*.custom_link' => ['nullable', 'regex:/^(#|https?:\/\/[^\s]+|[a-zA-Z0-9-]+\.[a-zA-Z]{2,})$/i'],
            'items.*.links.*.links.*.link'        => ['nullable', 'string', 'min:1', 'max:145'],
            'items.*.links.*.links.*.gid'         => ['nullable', 'string', 'min:2', 'max:225'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'                                => 'menu name',
            'items.*.name'                        => 'menu item name',
            'items.*.link'                        => 'menu item link',
            'items.*.gid'                         => 'menu item info',
            'items.*.links'                       => 'menu item links',
            'items.*.links.*.name'                => 'menu item name',
            'items.*.links.*.link'                => 'menu item link',
            'items.*.links.*.gid'                 => 'menu item info',
            'items.*.links.*.links'               => 'menu item links',
            'items.*.links.*.links.*.name'        => 'menu item name',
            'items.*.links.*.links.*.link'        => 'menu item link',
            'items.*.links.*.links.*.gid'         => 'menu item info',
            'items.*.custom_link'                 => 'custom link',
            'items.*.links.*.custom_link'         => 'custom link',
            'items.*.links.*.links.*.custom_link' => 'custom link',
        ];
    }
}
