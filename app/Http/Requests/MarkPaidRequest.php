<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MarkPaidRequest extends FormRequest
{
    public function authorize(): bool { return (bool) $this->user()?->isDoctor(); }

    public function rules(): array
    {
        return [
            'payment_method' => ['required', Rule::in(array_keys(config('clinic.payment_methods')))],
            'payment_reference' => ['nullable', 'string', 'max:80'],
        ];
    }
}
