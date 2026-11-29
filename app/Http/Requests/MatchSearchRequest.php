<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MatchSearchRequest extends FormRequest
{
    public function authorize(): bool { return (bool) $this->user()?->isPatient(); }

    public function rules(): array
    {
        return [
            'symptom' => ['required', 'string', 'min:3', 'max:200'],
            'city' => ['nullable', 'string', 'max:80'],
            'area' => ['nullable', 'string', 'max:80'],
        ];
    }
}
