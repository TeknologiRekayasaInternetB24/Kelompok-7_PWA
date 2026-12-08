<?php

namespace App\Http\Requests\Asrama;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return ['username' => ['required', 'string', 'max:100'], 'password' => ['required', 'string']];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Username/NIM wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ];
    }
}
