<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProdutoSeeder extends Seeder
{
    public function run(): void
    {
        $produtos = [
            // ---------------- Iluminação LED ----------------
            [
                'categoria' => 'iluminacao-led',
                'imagem' => 'img/produtos/iluminacao.jpg',
                'nome' => 'Lâmpada LED E27 9W 4000K',
                'descricao_curta' => 'Lâmpada LED standard com luz neutra, equivalente a 60W incandescente.',
                'descricao' => 'Lâmpada LED de 9W com casquilho E27 e luz branco neutro (4000K). '
                    .'Substitui uma lâmpada incandescente de 60W gastando muito menos energia. '
                    .'Ideal para hall, cozinha e zonas de trabalho.',
                'preco' => 4.99, 'stock' => 48, 'marca' => 'Philips',
                'potencia_w' => 9, 'temperatura_cor_k' => 4000, 'casquilho' => 'E27', 'voltagem' => '230V',
            ],
            [
                'categoria' => 'iluminacao-led',
                'imagem' => 'img/produtos/iluminacao.jpg',
                'nome' => 'Lâmpada LED E14 6W 2700K',
                'descricao_curta' => 'Luz quente para candeeiros de mesa, apliques e lustres.',
                'descricao' => 'Lâmpada LED de 6W com casquilho E14 e luz quente (2700K). '
                    .'Boa para candeeiros onde a lâmpada fica à vista, mantendo um ambiente acolhedor.',
                'preco' => 3.49, 'stock' => 60, 'marca' => 'Osram',
                'potencia_w' => 6, 'temperatura_cor_k' => 2700, 'casquilho' => 'E14', 'voltagem' => '230V',
            ],
            [
                'categoria' => 'iluminacao-led',
                'imagem' => 'img/produtos/iluminacao.jpg',
                'nome' => 'Foco LED GU10 5W 3000K',
                'descricao_curta' => 'Foco direcional para calhas e iluminação de destaque.',
                'descricao' => 'Foco LED de 5W com casquilho GU10 e luz quente (3000K). '
                    .'Concentra a luz num ponto, sendo ideal para realçar quadros, bancadas ou zonas de passagem.',
                'preco' => 2.79, 'stock' => 120, 'marca' => 'Aurora',
                'potencia_w' => 5, 'temperatura_cor_k' => 3000, 'casquilho' => 'GU10', 'voltagem' => '230V',
            ],
            [
                'categoria' => 'iluminacao-led',
                'imagem' => 'img/produtos/iluminacao.jpg',
                'nome' => 'Plafond LED de teto 24W',
                'descricao_curta' => 'Plafond redondo para salas e quartos, com luz uniforme.',
                'descricao' => 'Plafond LED de 24W com difusor opalino que espalha a luz de forma uniforme. '
                    .'Fica bem em salas, quartos e corredores. Estrutura em alumínio branco mate.',
                'preco' => 34.90, 'stock' => 14, 'marca' => 'Farel',
                'potencia_w' => 24, 'temperatura_cor_k' => 4000, 'casquilho' => null, 'voltagem' => '230V',
            ],
            [
                'categoria' => 'iluminacao-led',
                'imagem' => 'img/produtos/iluminacao.jpg',
                'nome' => 'Fita LED 5 metros 3000K',
                'descricao_curta' => 'Fita adesiva de 5 metros para sancas e mobiliário.',
                'descricao' => 'Fita LED de 5 metros com luz quente (3000K) e adesivo no verso. '
                    .'Pode ser cortada à medida e colada em sancas, prateleiras ou atrás da televisão.',
                'preco' => 19.90, 'stock' => 22, 'marca' => 'Xiaomi',
                'potencia_w' => 24, 'temperatura_cor_k' => 3000, 'casquilho' => null, 'voltagem' => '12V',
            ],
            [
                'categoria' => 'iluminacao-led',
                'imagem' => 'img/produtos/iluminacao.jpg',
                'nome' => 'Spot LED de encastrar 7W',
                'descricao_curta' => 'Projetor para teto falso, indicado para casas de banho.',
                'descricao' => 'Spot LED de encastrar com 7W e proteção IP44, próprio para casas de banho e cozinhas. '
                    .'Corpo orientável que permite apontar a luz para onde for preciso.',
                'preco' => 12.50, 'stock' => 35, 'marca' => 'Orbital',
                'potencia_w' => 7, 'temperatura_cor_k' => 4000, 'casquilho' => null, 'voltagem' => '230V',
            ],

            // ---------------- Interruptores e Tomadas ----------------
            [
                'categoria' => 'interruptores-e-tomadas',
                'imagem' => 'img/produtos/interruptores.jpg',
                'nome' => 'Interruptor simples branco',
                'descricao_curta' => 'Interruptor de parede branco, fácil de instalar.',
                'descricao' => 'Interruptor simples de 10A com placa branca mate. '
                    .'Encaixa nas caixas de aparelhagem normais e é indicado para qualquer divisão da casa.',
                'preco' => 3.20, 'stock' => 90, 'marca' => 'Efapel',
                'potencia_w' => null, 'temperatura_cor_k' => null, 'casquilho' => null, 'voltagem' => '250V',
            ],
            [
                'categoria' => 'interruptores-e-tomadas',
                'imagem' => 'img/produtos/interruptores.jpg',
                'nome' => 'Tomada dupla com terra',
                'descricao_curta' => 'Duas tomadas numa só placa, com proteção para crianças.',
                'descricao' => 'Tomada dupla de 16A com contacto de terra e obturadores de segurança. '
                    .'Permite ligar dois aparelhos no mesmo ponto, com placa branca discreta.',
                'preco' => 5.40, 'stock' => 75, 'marca' => 'Efapel',
                'potencia_w' => null, 'temperatura_cor_k' => null, 'casquilho' => null, 'voltagem' => '250V',
            ],
            [
                'categoria' => 'interruptores-e-tomadas',
                'imagem' => 'img/produtos/interruptores.jpg',
                'nome' => 'Tomada USB-C 30W',
                'descricao_curta' => 'Tomada de parede com carregador USB-C rápido integrado.',
                'descricao' => 'Tomada que junta uma entrada normal e uma porta USB-C de 30W com carregamento rápido. '
                    .'Carrega o telemóvel ou o portátil sem precisar de carregador à vista.',
                'preco' => 18.90, 'stock' => 18, 'marca' => 'Schneider',
                'potencia_w' => 30, 'temperatura_cor_k' => null, 'casquilho' => null, 'voltagem' => '250V',
            ],

            // ---------------- Domótica e Sensores ----------------
            [
                'categoria' => 'domotica-e-sensores',
                'imagem' => 'img/produtos/domotica.jpg',
                'nome' => 'Detetor de movimento 180º',
                'descricao_curta' => 'Acende a luz quando deteta presença, até 12 metros.',
                'descricao' => 'Sensor de movimento com ângulo de 180º e alcance até 12 metros. '
                    .'Liga automaticamente a iluminação de entradas, garagens ou corredores.',
                'preco' => 14.90, 'stock' => 24, 'marca' => 'Steinel',
                'potencia_w' => null, 'temperatura_cor_k' => null, 'casquilho' => null, 'voltagem' => '230V',
            ],
            [
                'categoria' => 'domotica-e-sensores',
                'imagem' => 'img/produtos/domotica.jpg',
                'nome' => 'Interruptor inteligente WiFi',
                'descricao_curta' => 'Controla a luz pela app do telemóvel ou por voz.',
                'descricao' => 'Interruptor inteligente com ligação WiFi. '
                    .'Permite ligar e desligar a luz pela app, por voz (Alexa ou Google) ou por horários. '
                    .'Instala-se numa caixa normal e não precisa de hub.',
                'preco' => 16.90, 'stock' => 20, 'marca' => 'Sonoff',
                'potencia_w' => null, 'temperatura_cor_k' => null, 'casquilho' => null, 'voltagem' => '230V',
            ],
            [
                'categoria' => 'domotica-e-sensores',
                'imagem' => 'img/produtos/domotica.jpg',
                'nome' => 'Termostato inteligente',
                'descricao_curta' => 'Controla o aquecimento da casa pela app.',
                'descricao' => 'Termostato com ecrã tátil e programação semanal pela app. '
                    .'Mantém a casa à temperatura certa e ajuda a poupar no aquecimento.',
                'preco' => 89.90, 'stock' => 6, 'marca' => 'Google Nest',
                'potencia_w' => null, 'temperatura_cor_k' => null, 'casquilho' => null, 'voltagem' => '230V',
            ],
        ];

        $categorias = Categoria::pluck('id', 'slug');

        foreach ($produtos as $dados) {
            $categoriaId = $categorias[$dados['categoria']] ?? null;

            if (! $categoriaId) {
                continue;
            }

            Produto::updateOrCreate(
                ['slug' => Str::slug($dados['nome'])],
                [
                    'categoria_id' => $categoriaId,
                    'nome' => $dados['nome'],
                    'descricao_curta' => $dados['descricao_curta'],
                    'descricao' => $dados['descricao'],
                    'preco' => $dados['preco'],
                    'stock' => $dados['stock'],
                    'marca' => $dados['marca'],
                    'potencia_w' => $dados['potencia_w'],
                    'temperatura_cor_k' => $dados['temperatura_cor_k'],
                    'casquilho' => $dados['casquilho'],
                    'voltagem' => $dados['voltagem'],
                    'imagem_url' => $dados['imagem'],
                ]
            );
        }
    }
}
