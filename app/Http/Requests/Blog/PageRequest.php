<?php

namespace App\Http\Requests\Blog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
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
            'slug'             => ['required', 'string', 'max:255', Rule::unique("blog_pages")
                ->where("user_id", auth()->id())
                ->ignore($this->blog_page, 'slug')],
            'status'           => ['required', 'boolean'],
            'published'        => ['required', 'boolean'],
            'description'      => ['nullable', 'string'],
            'gallery_id'       => ['nullable'],
            'parent_id'        => ['nullable'],
        ];
    }
}
