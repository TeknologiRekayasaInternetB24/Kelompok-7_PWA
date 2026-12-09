<?php

namespace App\Http\Requests\Asrama;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResidentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return ['username.regex' => 'Username hanya boleh huruf, angka, titik, strip, dan garis bawah.'];
    }

    public function rules(): array
    {
        $resident = $this->route('resident');
        $userId = $resident?->user_id;

        $rules = [
            'full_name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique('users', 'username')->ignore($userId)],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($userId)],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'origin_city' => ['required', 'string', 'max:100'],
            'campus' => ['required', 'string', 'max:150'],
            'study_program' => ['required', 'string', 'max:150'],
            'batch_year' => ['required', 'integer', 'between:2000,2100'],
            'move_in_date' => ['nullable', 'date'],
            'study_end_date' => ['nullable', 'date'],
        ];

        if (! $resident) {
            $rules['password'] = ['required', 'string', 'min:8', 'max:100'];
        }

        return $rules;
    }
}
