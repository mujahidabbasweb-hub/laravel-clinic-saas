<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class DoctorProfileRequest extends FormRequest
{
    public function authorize(): bool { return (bool) $this->user()?->isDoctor(); }

    public function rules(): array
    {
        $tag = ['string', 'min:2', 'max:60', "regex:/^[\\pL\\pN\\s\\-\\.\\/\\(\\)&,']+$/u"];

        return [
            'phone' => ['required', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'specialization' => ['required', 'string', 'max:120'],
            'qualification' => ['nullable', 'string', 'max:200'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:70'],
            'consultation_fee' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'clinic_name' => ['nullable', 'string', 'max:150'],
            'clinic_address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:80'],
            'area' => ['nullable', 'string', 'max:80'],
            'bio' => ['nullable', 'string', 'max:1500'],
            'diseases' => ['required', 'array', 'min:1', 'max:30'],
            'diseases.*' => $tag,
            'schedule' => ['nullable', 'array'],
            'schedule.*.enabled' => ['nullable', 'boolean'],
            'schedule.*.start' => ['nullable', 'date_format:H:i'],
            'schedule.*.end' => ['nullable', 'date_format:H:i'],
            'schedule.*.slot_minutes' => ['nullable', 'integer', 'in:'.implode(',', config('clinic.slot_options'))],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $any = false;
            foreach ((array) $this->input('schedule', []) as $day => $row) {
                if (! (int) ($row['enabled'] ?? 0)) {
                    continue;
                }
                $any = true;
                if (! ctype_digit((string) $day) || (int) $day > 6) {
                    $v->errors()->add('schedule', 'Invalid day in schedule.');
                    continue;
                }
                if (empty($row['start']) || empty($row['end']) || empty($row['slot_minutes'])) {
                    $v->errors()->add("schedule.$day", 'Set start time, end time and slot length for each working day.');
                } elseif ($row['end'] <= $row['start']) {
                    $v->errors()->add("schedule.$day", 'End time must be after start time.');
                }
            }
            if (! $any) {
                $v->errors()->add('schedule', 'Select at least one working day.');
            }
        });
    }
}
