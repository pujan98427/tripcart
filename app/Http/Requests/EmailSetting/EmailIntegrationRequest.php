<?php

namespace App\Http\Requests\EmailSetting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class EmailIntegrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $defaultRules = [
            'integration_type' => ['required', 'string', 'max:25'],
            'sender_name' => ['required', 'string', 'max:50'],
            'sender_email' => ['required', 'string', 'max:100', 'email'],
        ];
        $customRules = [];
        switch ($this->request->get('integration_type')) {
            case 'brevo':
                $customRules = [
                    'integration_data.api_key' => ['required', 'string', 'max:240'],
                    'integration_data.list_id' => ['nullable'],
                ];
                break;
            case 'sendgrid':
                $customRules = [
                    'integration_data.api_key' => ['required', 'string', 'max:240'],
                ];
                break;
            case 'other':
                $customRules = [
                    'integration_data.host' => ['required', 'string', 'max:200'],
                    'integration_data.port' => ['required', 'integer'],
                    'integration_data.username' => ['required', 'string', 'max:50'],
                    'integration_data.password' => ['required', 'string', 'max:100'],
                ];
                break;
                // Add here case for sendGrid after adding sendGrid
            default:
                $customRules = [
                    'integration_data.api_key' => ['required', 'string', 'max:240'],
                    'integration_data.list_id' => ['nullable'], 
                ];
                break;
        }
        $integration_data = [];
        foreach ($customRules as $key=>$rule) {
            if (str_contains($key, 'integration_data')) {
                $key = explode('.', $key)[1];
                $integration_data[$key] = $rule;
            }
        }
        $finalRules = array_merge($defaultRules, $integration_data);
        return $finalRules;
    }
    
    public function messages()
    {
        return [
            'integration_data.api_key.required' => 'API Key is required',
            'integration_data.host.required' => 'Host is required',
            'integration_data.port.required' => 'Port is required',
            'integration_data.port.integer' => 'Port must be a number',
            'integration_data.username.required' => 'Username is required',
            'integration_data.username.max' => 'Username must be less than 50 characters',
            'integration_data.password.required' => 'Password is required',
            'integration_data.password.max' => 'Password must be less than 100 characters',
        ];
    }
}
