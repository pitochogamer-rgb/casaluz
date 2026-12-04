<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'min:3', 'max:80', Rule::unique('categorias', 'nome')],
            'descricao' => ['nullable', 'string', 'min:10', 'max:1000'],
            'icone' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome da categoria é obrigatório.',
            'nome.min' => 'O nome da categoria deve ter pelo menos 3 caracteres.',
            'nome.max' => 'O nome da categoria não pode exceder 80 caracteres.',
            'nome.unique' => 'Já existe uma categoria com esse nome.',
            'descricao.min' => 'A descrição deve ter pelo menos 10 caracteres.',
            'descricao.max' => 'A descrição não pode exceder 1000 caracteres.',
            'icone.max' => 'O ícone não pode exceder 20 caracteres.',
        ];
    }
}
