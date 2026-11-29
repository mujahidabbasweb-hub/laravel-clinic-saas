<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookAppointmentRequest extends FormRequest
{
    public function authorize(): bool { return (bool) $this->user()?->isPatient(); }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.now()->addDays(config('clinic.booking_window_days'))->toDateString()],
            'start_time' => ['required', 'date_format:H:i'],
            'symptoms' => ['required', 'string', 'min:3', 'max:500'],
            'patient_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
