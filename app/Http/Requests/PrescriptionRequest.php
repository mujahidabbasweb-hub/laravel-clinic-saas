<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrescriptionRequest extends FormRequest
{
    public function authorize(): bool { return (bool) $this->user()?->isDoctor(); }

    public function rules(): array
    {
        return [
            'diagnosis' => ['required', 'string', 'max:500'],
            'advice' => ['nullable', 'string', 'max:2000'],
            'follow_up_date' => ['nullable', 'date', 'after_or_equal:today'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.medicine' => ['required', 'string', 'max:120'],
            'items.*.dosage' => ['nullable', 'string', 'max:60'],
            'items.*.frequency' => ['nullable', 'string', 'max:60'],
            'items.*.duration' => ['nullable', 'string', 'max:60'],
            'items.*.instructions' => ['nullable', 'string', 'max:200'],
            'mark_completed' => ['nullable', 'boolean'],
        ];
    }
}
