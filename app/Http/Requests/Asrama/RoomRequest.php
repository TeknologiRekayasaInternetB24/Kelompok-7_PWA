<?php

namespace App\Http\Requests\Asrama;

use Illuminate\Foundation\Http\FormRequest;

class RoomRequest extends FormRequest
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
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'is_under_maintenance' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'capacity.required' => 'Kapasitas kamar wajib diisi.',
            'capacity.min' => 'Kapasitas kamar minimal 1 orang.',
            'capacity.max' => 'Kapasitas kamar maksimal 50 orang.',
            'notes.max' => 'Catatan maksimal 255 karakter.',
        ];
    }
}
