<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nome' => 'Iluminação LED',
                'icone' => '💡',
                'descricao' => 'Lâmpadas, focos, plafonds e fitas LED para iluminar a casa.',
            ],
            [
                'nome' => 'Interruptores e Tomadas',
                'icone' => '🔌',
                'descricao' => 'Interruptores, tomadas e mecanismos para todas as divisões.',
            ],
            [
                'nome' => 'Domótica e Sensores',
                'icone' => '📡',
                'descricao' => 'Sensores de movimento, interruptores inteligentes e termostatos.',
            ],
        ];

        foreach ($categorias as $categoria) {
            Categoria::updateOrCreate(
                ['slug' => Str::slug($categoria['nome'])],
                [
                    'nome' => $categoria['nome'],
                    'icone' => $categoria['icone'],
                    'descricao' => $categoria['descricao'],
                ]
            );
        }
    }
}
