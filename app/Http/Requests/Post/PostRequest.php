<?php

namespace App\Http\Requests\Post;

use App\Rules\UniqueSlug;
use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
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
     * @return array
     */
    public function rules(): array
    {
        return [
            'title'            => ['required', 'string', 'max:255'],
            'slug'             => ['required', 'string', 'max:255', new UniqueSlug( 'posts', $this->post ?? null, 'slug')],
            'status'           => ['required', 'boolean'],
            'published'        => ['required', 'boolean'],
            'description'      => ['nullable', 'string'],
            'post_category_id' => ['nullable', 'array'],
            'gallery_id'       => ['nullable'],
            'author_id'        => ['nullable'],
            'published_on'     => ['nullable', 'date'],
        ];
    }

    public function messages()
    {
        return [
            "post_category_id.required" => "Please select post category"
        ];
    }

    public function attributes(): array
    {
        return [
            'slug' => 'link',
        ];
    }
}
