<?php

namespace App\Http\Requests\Blog;

use App\Rules\UniqueSlug;
use Illuminate\Foundation\Http\FormRequest;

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
            'title'       => ['required', 'string', 'max:255'],
            'slug'        => ['required', 'string', 'max:255', new UniqueSlug( 'blog_pages', $this->blog_page ?? null, 'slug')],
            'status'      => ['required', 'boolean'],
            'published'   => ['required', 'boolean'],
            'description' => ['nullable', 'string'],
            'gallery_id'  => ['nullable'],
            'parent_id'   => ['nullable'],
        ];
    }

    public function attributes(): array
    {
        return [
            'slug' => 'link',
        ];
    }
}
