<?php

namespace App\Http\Requests\Asrama;

use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'forgot_username' => ['required', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:150'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'forgot_username.required' => 'Username / NIM wajib diisi untuk pengajuan reset.',
            'note.max' => 'Catatan maksimal 150 karakter.',
        ];
    }
}
