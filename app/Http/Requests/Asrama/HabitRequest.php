<?php

namespace App\Http\Requests\Asrama;

use Illuminate\Foundation\Http\FormRequest;

class HabitRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:boolean,count'],
            'unit' => ['nullable', 'string', 'max:20'],
            'max_value' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65000'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
