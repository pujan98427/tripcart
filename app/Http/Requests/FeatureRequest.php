<?php

namespace App\Http\Requests;

use App\Models\Agency;
use App\Models\FeatureRedirection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FeatureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $agency = Agency::where('id', userAgency('id'))->first();
        
        return [
            'redirection' => ['nullable', 'array'],
            'redirection.from' => [
                $this->input('redirection') ? 'required' : 'nullable',
                'url', 
                'max:150', 
                Rule::unique("feature_redirections", "from")
                    ->where(function ($query) use ($agency) {
                        $query->where("agency_id", $agency->id);
                    })
                    ->ignore($this->input('redirection.from'), 'from'),
                function ($attribute, $value, $fail) use ($agency) {
                    // Custom validation for checking if the URL may cause a redirect loop
                    $urlExists = FeatureRedirection::where('agency_id', $agency->id)
                                    ->where(function ($query) use ($value) {
                                        $query->where('from', $this->input('redirection.to'));
                                    })->exists();

                    if(substr_count($value, '//') > 1 || substr_count($this->input('redirection.to'), '//') > 1){
                        $fail('The url must not contain more than one //');
                    }
                    
                    if ($urlExists) {
                        $fail('The url already exists or causes a redirect loop.');
                    }
                },
            ],
            'redirection.to' => [
                $this->input('redirection') ? 'required' : 'nullable', 
                'url', 
                'max:150',
                function ($attribute, $value, $fail) {
                    // Custom validation to check if from and to URLs are the same
                    if ($this->input('redirection.from') === $value) {
                        $fail('The to url must be different from the from URL.');
                    }
                },
            ],
            'redirection.identifier' => ['nullable', 'string'],
            'custom_script' => ['nullable', 'array'],
            'custom_css' => ['nullable', 'array'],
            'reCaptcha' => ['nullable', 'array'],
            'reCaptcha.site_key' => ['nullable', 'string'],
            'reCaptcha.secret_key' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'redirection.from.required' => 'The :attribute is required.',
            'redirection.to.required' => 'The :attribute is required.',
            'redirection.from.unique' => 'The :attribute must be unique.',
            'redirection.to.different' => 'The to URL must be different from the from URL.',
        ];
    }

    public function attributes()
    {
        return [
            'redirection.from' => 'from',
            'redirection.to' => 'to',
        ];
    }
}
