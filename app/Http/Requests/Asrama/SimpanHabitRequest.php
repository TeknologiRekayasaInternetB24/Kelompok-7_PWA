<?php

namespace App\Http\Requests\Asrama;

use App\Support\Asrama\Wib;
use Illuminate\Foundation\Http\FormRequest;

class SimpanHabitRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date_format:Y-m-d', 'before_or_equal:'.Wib::today()->toDateString(), 'after_or_equal:'.Wib::today()->subDays(60)->toDateString()],
            'nilai' => ['nullable', 'array'],
            'nilai.*' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
            'tanggal.after_or_equal' => 'Tanggal maksimal 60 hari ke belakang.',
            'nilai.*.integer' => 'Nilai habit harus berupa bilangan bulat (tanpa desimal).',
        ];
    }
}
