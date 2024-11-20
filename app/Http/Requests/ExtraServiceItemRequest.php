<?php

namespace App\Http\Requests;

use App\Rules\UniqueServiceItemTitle;
use Illuminate\Foundation\Http\FormRequest;

class ExtraServiceItemRequest extends FormRequest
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
        $serviceItems = $this->input('serviceItems');
        $titles = array_column($serviceItems, 'title');
        
        $rules = [];
        $rules['title'] = ['required', 'string', 'min:1'];
        foreach($serviceItems as $key => $items){
                $rules["serviceItems.$key.title"] = ['required', 'string', 'min:1', new UniqueServiceItemTitle($titles)];
                $rules["serviceItems.$key.description"] = ['nullable', 'string'];
                $rules["serviceItems.$key.price"] = ['required', 'numeric', 'max:100000000', 'min:1'];
        }

        return $rules;
    }

    public function messages()
    {
        $serviceItems = $this->input('serviceItems');

        $errors = [];

        foreach($serviceItems as $key => $items){
            $errors["serviceItems.$key.title.required"] = "The title is required";
            $errors["serviceItems.$key.price.required"] = "The price is required";
            $errors["serviceItems.$key.price.numeric"] = "The price must be a number";
            $errors["serviceItems.$key.price.max"] = "The price exceeds the allowed limit";
            $errors["serviceItems.$key.price.min"] = "The price must be greater than 0";
        }

        return $errors;
    }
}
