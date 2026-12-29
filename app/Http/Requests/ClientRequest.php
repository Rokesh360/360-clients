<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'regex:/^[0-9]{10,50}$/', 'max:50'],
            'company' => ['nullable', 'string', 'max:255'],
            'industry_id' => ['required', 'exists:industries,id,status,active'],
            'category_id' => ['required', 'exists:categories,id,status,active'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.email' => 'Please enter a valid email address.',
            'phone.regex' => 'Please enter a valid phone number containing at least 10 digits only.',
        ];
    }
}
