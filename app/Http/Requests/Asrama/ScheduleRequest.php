<?php

namespace App\Http\Requests\Asrama;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ScheduleRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('schedule')?->id;

        return [
            'resident_id' => ['required', Rule::exists('residents', 'id')->where('status', 'aktif')],
            'duty_task_id' => ['required', Rule::exists('duty_tasks', 'id')],
            'duty_date' => [
                'required',
                'date_format:Y-m-d',
                function ($attribute, $value, $fail) use ($id) {
                    $exists = \Illuminate\Support\Facades\DB::table('duty_schedules')
                        ->where('resident_id', $this->input('resident_id'))
                        ->where('duty_task_id', $this->input('duty_task_id'))
                        ->where(function ($q) use ($value) {
                            $q->where('duty_date', $value)
                              ->orWhere('duty_date', 'like', $value . '%');
                        })
                        ->when($id, fn ($q) => $q->where('id', '!=', $id))
                        ->exists();

                    if ($exists) {
                        $fail('Bentrok: penghuni ini sudah dijadwalkan pada tugas dan tanggal yang sama.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return ['duty_date.unique' => 'Bentrok: penghuni ini sudah dijadwalkan pada tugas dan tanggal yang sama.'];
    }
}
