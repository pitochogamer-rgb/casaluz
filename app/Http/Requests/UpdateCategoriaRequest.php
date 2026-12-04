<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateCategoriaRequest extends StoreCategoriaRequest
{
    public function rules(): array
    {
        $categoria = $this->route('categoria');

        return [
            'nome' => [
                'required',
                'string',
                'min:3',
                'max:80',
                Rule::unique('categorias', 'nome')->ignore($categoria?->id),
            ],
            'descricao' => ['nullable', 'string', 'min:10', 'max:1000'],
            'icone' => ['nullable', 'string', 'max:20'],
        ];
    }
}
