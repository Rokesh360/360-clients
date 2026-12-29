<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndustryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $industry = $this->route('industry');
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('industries', 'name')->ignore($industry)],
            'status' => ['required', 'in:active,inactive'],
        ];
    }
}
