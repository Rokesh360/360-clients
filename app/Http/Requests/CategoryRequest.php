<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $category = $this->route('category');
        $categoryId = $category?->id;

        return [
            'name' => [
                'required', 'string', 'max:255',
                \Illuminate\Validation\Rule::unique('categories', 'name')->ignore($categoryId),
            ],
            'status' => ['required', 'in:active,inactive'],
        ];
    }
}
