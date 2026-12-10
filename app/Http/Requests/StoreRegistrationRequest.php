<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => is_string($this->full_name) ? trim($this->full_name) : $this->full_name,
            'email' => is_string($this->email) ? strtolower(trim($this->email)) : $this->email,
            'mobile' => is_string($this->mobile) ? preg_replace('/\s+/', '', trim($this->mobile)) : $this->mobile,
        ]);
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'mobile' => ['required', 'regex:/^09\d{9}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address (for example, name@example.com).',
            'mobile.required' => 'Please enter your Philippine mobile number.',
            'mobile.regex' => 'Mobile number must be 11 digits starting with 09 (for example, 09171234567).',
        ];
    }
}
