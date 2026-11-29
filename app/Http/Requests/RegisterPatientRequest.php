<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterPatientRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    // NOTE: no `role`/`is_admin` field is accepted here. Patients are always created with role=patient on the server.
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'gender' => ['nullable', 'in:male,female,other'],
            'city' => ['required', 'string', 'max:80'],
            'area' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:255'],
            'accept_terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return ['accept_terms.accepted' => 'Please confirm the medical disclaimer and privacy notice.'];
    }
}
