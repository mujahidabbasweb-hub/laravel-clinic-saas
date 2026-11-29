<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PatientProfileRequest extends FormRequest
{
    public function authorize(): bool { return (bool) $this->user()?->isPatient(); }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'gender' => ['nullable', 'in:male,female,other'],
            'date_of_birth' => ['nullable', 'date', 'before:today', 'after:1900-01-01'],
            'city' => ['required', 'string', 'max:80'],
            'area' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:255'],
        ];
    }
}
