<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('product') ? $this->route('product')->id : null;
        $imageRule = $id ? 'nullable' : 'required';

        return [
            'category_id'    => 'required|exists:categories,id',
            'subcategory_id' => 'required|exists:subcategories,id',
            'name'           => 'required|string|max:255',
            'slug'           => "nullable|string|max:255|unique:products,slug,{$id}",
            'description'    => 'required|string',
            'image'          => "{$imageRule}|image|mimes:jpeg,png,jpg,webp,gif|max:2048",
            'old_price'      => 'nullable|numeric|min:0',
            'new_price'      => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required'    => 'Please select a category.',
            'category_id.exists'      => 'The selected category does not exist.',
            'subcategory_id.required' => 'Please select a subcategory.',
            'subcategory_id.exists'   => 'The selected subcategory does not exist.',
            'name.required'           => 'Product name is required.',
            'description.required'    => 'Product description is required.',
            'image.required'          => 'Product image is required.',
            'image.image'             => 'The uploaded file must be an image.',
            'image.mimes'             => 'Image must be jpeg, png, jpg, webp, or gif.',
            'image.max'               => 'Image size must not exceed 2MB.',
            'new_price.required'      => 'New price is required.',
            'new_price.numeric'       => 'New price must be a valid number.',
            'old_price.numeric'       => 'Old price must be a valid number.',
            'slug.unique'             => 'This slug is already taken. Please choose a different one.',
        ];
    }
}
