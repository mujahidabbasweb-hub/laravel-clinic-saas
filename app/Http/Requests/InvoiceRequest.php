<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InvoiceRequest extends FormRequest
{
    public function authorize(): bool { return (bool) $this->user()?->isDoctor(); }

    public function rules(): array
    {
        $methods = array_keys(config('clinic.payment_methods'));

        return [
            'amount' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'discount' => ['nullable', 'numeric', 'min:0', 'lte:amount'],
            'notes' => ['nullable', 'string', 'max:500'],
            'mark_paid' => ['nullable', 'boolean'],
            'payment_method' => ['required_if:mark_paid,1', 'nullable', Rule::in($methods)],
            'payment_reference' => ['nullable', 'string', 'max:80'],
        ];
    }
}
