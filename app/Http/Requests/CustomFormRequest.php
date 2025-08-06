<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomFormRequest extends FormRequest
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
            'title'               => ['required', 'string', 'max:255'],
            'slug'                => [
                'required', 'string', 'max:255', Rule::unique("custom_forms")->ignore($this->slug, 'slug')
            ],
            'is_active'           => ['required'],
            'button_label'        => ['required', 'string', 'max:255'],
            'form_fields'         => ['required'],
            'form_fields.*.label' => ['required', 'string', 'max:255'],
            'form_settings'       => ['required'],
            'form_settings.admin_notification_to_address' => ['required', 'string', 'max:1000'],
            'form_settings.*'     => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'slug'                => 'link',
            'is_active'           => 'status',
            'form_fields.*.label' => 'label',
            'button_label'        => 'button label',
        ];
    }

    public function messages(): array
    {
        return [
            'form_settings.admin_notification_subject.required'    => 'Admin Notification Subject is required',
            'form_settings.admin_notification_to_address.required' => 'Admin Notification To Address is required',
            'form_settings.confirmation_message.required'          => 'Confirmation Message is required',
            'form_settings.email_message.required'                 => 'Email Message is required',
            'form_settings.email_subject.required'                 => 'Email Subject is required',
            'form_settings.from_address.required'                  => 'From Address is required',
            'form_settings.from_name.required'                     => 'From Name is required',
            'form_settings.reply_to.required'                      => 'Reply To is required',
            'button_label.required'                                => 'Button Label is required',
            'form_settings.admin_notification_to_address.max'      => 'Admin Notification To Address must be less than 1000 characters',
        ];
    }
}
