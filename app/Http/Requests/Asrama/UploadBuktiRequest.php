<?php

namespace App\Http\Requests\Asrama;

use Illuminate\Foundation\Http\FormRequest;

class UploadBuktiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'photos' => ['required', 'array', 'min:2', 'max:4'],
            'photos.*' => ['required', 'file', 'mimetypes:image/jpeg', 'max:3072'],
            'tokens' => ['required', 'array', 'min:2', 'max:4'],
            'tokens.*' => ['required', 'string', 'size:64'],
            'captured_at' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }

    public function messages(): array
    {
        return [
            'photos.min' => 'Minimal 2 foto bukti.',
            'photos.max' => 'Maksimal 4 foto bukti.',
            'photos.*.mimetypes' => 'Foto harus berformat JPEG dari kamera.',
            'photos.*.max' => 'Ukuran tiap foto maksimal 3 MB.',
        ];
    }
}
