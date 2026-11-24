<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContributorNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|required_without:new_category|integer|exists:categories,id',
            'new_category' => 'nullable|string|max:100',
            'content' => 'required|string|min:50',
            'meta_description' => 'nullable|string|max:255',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'custom_tags' => 'nullable|string|max:255',
        ];
    }
}
