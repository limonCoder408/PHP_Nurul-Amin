<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $passwordConfig = config('security.password', []);

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9\s\-_\.]+$/',
            ],
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                Password::min($passwordConfig['min_length'] ?? 8)
                    ->when($passwordConfig['require_uppercase'] ?? true, fn ($rule) => $rule->letters()->mixedCase())
                    ->when($passwordConfig['require_numbers'] ?? true, fn ($rule) => $rule->numbers())
                    ->when($passwordConfig['require_symbols'] ?? false, fn ($rule) => $rule->symbols()),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Name contains invalid characters.',
            'email.email' => 'Please provide a valid email address.',
            'password.min' => 'Password must be at least ' . (config('security.password.min_length', 8)) . ' characters.',
        ];
    }
}

