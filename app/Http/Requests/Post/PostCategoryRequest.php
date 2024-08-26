<?php

namespace App\Http\Requests\Post;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostCategoryRequest extends FormRequest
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
//        check if request does not have slug then generate slug
        if (!request()->has("slug")) {
            $this->merge(["slug" => Str::slugify(Post::class, $this->title)]);
        }

        return [
            'title'       => ['required', 'string', 'max:255'],
//            'slug'        => ['sometimes', 'string', 'max:255'],
            'slug'        => ['required', 'string', 'max:255', Rule::unique("post_categories")
                ->where("agency_id", userAgency("id"))
                ->ignore($this->post_category, 'slug')],
            'description' => ['nullable', 'string'],
            'parent_id'   => ['nullable', function ($attr, $val, $fail) {
                $parentPostCategory = PostCategory::with("parentPostCategory")->find($val);
                if (!$parentPostCategory) {
                    $fail('Parent post category not found');
                }
                if (!is_null($parentPostCategory->parentPostCategory)) {
                    $fail('Parent post category cannot have parent');
                }
            }],
        ];
    }

    public function attributes(): array
    {
        return [
            'slug' => 'link',
        ];
    }
}
