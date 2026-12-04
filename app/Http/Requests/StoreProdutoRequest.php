<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'min:5', 'max:120'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'descricao_curta' => ['required', 'string', 'min:10', 'max:180'],
            'descricao' => ['required', 'string', 'min:30'],
            'preco' => ['required', 'numeric', 'min:0.01', 'max:99999'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'marca' => ['nullable', 'string', 'max:80'],
            'potencia_w' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'temperatura_cor_k' => ['nullable', 'integer', 'min:1000', 'max:12000'],
            'casquilho' => ['nullable', 'string', 'max:20'],
            'voltagem' => ['nullable', 'string', 'max:30'],
            'imagem_url' => ['nullable', 'string', 'max:255'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O nome do produto é obrigatório.',
            'nome.min' => 'O nome do produto deve ter pelo menos 5 caracteres.',
            'nome.max' => 'O nome do produto não pode exceder 120 caracteres.',
            'categoria_id.required' => 'Escolha a categoria do produto.',
            'categoria_id.exists' => 'A categoria escolhida não existe.',
            'descricao_curta.required' => 'A descrição curta é obrigatória.',
            'descricao_curta.min' => 'A descrição curta deve ter pelo menos 10 caracteres.',
            'descricao_curta.max' => 'A descrição curta não pode exceder 180 caracteres.',
            'descricao.required' => 'A descrição completa é obrigatória.',
            'descricao.min' => 'A descrição completa deve ter pelo menos 30 caracteres.',
            'preco.required' => 'Indique o preço do produto.',
            'preco.numeric' => 'O preço deve ser um valor numérico (ex: 19.90).',
            'preco.min' => 'O preço tem de ser superior a 0 €.',
            'stock.required' => 'Indique o stock disponível.',
            'stock.integer' => 'O stock tem de ser um número inteiro.',
            'potencia_w.integer' => 'A potência tem de ser um número inteiro em watts.',
            'temperatura_cor_k.integer' => 'A temperatura de cor tem de ser um número inteiro em Kelvin.',
            'temperatura_cor_k.min' => 'A temperatura de cor mínima é 1000K.',
            'temperatura_cor_k.max' => 'A temperatura de cor máxima é 12000K.',
            'imagem.image' => 'O ficheiro enviado tem de ser uma imagem.',
            'imagem.mimes' => 'A imagem tem de ser do tipo JPG, JPEG, PNG ou WEBP.',
            'imagem.max' => 'A imagem não pode exceder 2 MB (2048 KB).',
            'imagem_url.max' => 'O endereço da imagem não pode exceder 255 caracteres.',
        ];
    }

    public function attributes(): array
    {
        return [
            'categoria_id' => 'categoria',
            'descricao_curta' => 'descrição curta',
            'potencia_w' => 'potência (W)',
            'temperatura_cor_k' => 'temperatura de cor (K)',
            'imagem_url' => 'endereço da imagem',
        ];
    }
}
