<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubcategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('subcategory') ? $this->route('subcategory')->id : null;

        return [
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'slug'        => "nullable|string|max:255|unique:subcategories,slug,{$id}",
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Please select a parent category.',
            'category_id.exists'   => 'The selected category does not exist.',
            'name.required'        => 'Subcategory name is required.',
            'name.max'             => 'Subcategory name must not exceed 255 characters.',
            'slug.unique'          => 'This slug is already taken. Please choose a different one.',
        ];
    }
}
