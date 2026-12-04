<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'min:3', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'assunto' => ['required', 'string', 'min:5', 'max:120'],
            'mensagem' => ['required', 'string', 'min:15', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'Indique o seu nome.',
            'nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'email.required' => 'Indique o seu email.',
            'email.email' => 'O email indicado não é válido.',
            'assunto.required' => 'Indique o assunto da mensagem.',
            'assunto.min' => 'O assunto deve ter pelo menos 5 caracteres.',
            'mensagem.required' => 'Escreva a sua mensagem.',
            'mensagem.min' => 'A mensagem deve ter pelo menos 15 caracteres.',
            'mensagem.max' => 'A mensagem não pode exceder 2000 caracteres.',
        ];
    }
}
