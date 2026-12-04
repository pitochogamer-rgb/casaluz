<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'morada' => ['required', 'string', 'min:10', 'max:255'],
            'telefone' => ['nullable', 'string', 'regex:/^[0-9+ ]{9,15}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'morada.required' => 'Indique a morada de entrega.',
            'morada.min' => 'A morada deve ter pelo menos 10 caracteres.',
            'morada.max' => 'A morada não pode exceder 255 caracteres.',
            'telefone.regex' => 'O telefone deve conter entre 9 e 15 dígitos.',
        ];
    }
}
