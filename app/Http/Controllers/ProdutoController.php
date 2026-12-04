<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdutoController extends Controller
{
    public function index(Request $request): View
    {
        $pesquisa = trim((string) $request->query('q', ''));
        $categoriaSlug = $request->query('categoria');
        $ordenar = (string) $request->query('ordenar', 'recentes');

        $produtos = Produto::with('categoria')
            ->pesquisa($pesquisa ?: null)
            ->when($categoriaSlug, function ($query, $slug) {
                $query->whereHas('categoria', fn ($q) => $q->where('slug', $slug));
            })
            ->when(true, function ($query) use ($ordenar) {
                match ($ordenar) {
                    'preco_asc' => $query->orderBy('preco'),
                    'preco_desc' => $query->orderByDesc('preco'),
                    'nome_asc' => $query->orderBy('nome'),
                    'nome_desc' => $query->orderByDesc('nome'),
                    default => $query->latest(),
                };
            })
            ->paginate(9)
            ->withQueryString();

        $categorias = Categoria::orderBy('nome')->get();

        return view('produtos.index', compact('produtos', 'categorias', 'pesquisa', 'categoriaSlug', 'ordenar'));
    }

    public function show(Produto $produto): View
    {
        $produto->load('categoria');

        $relacionados = Produto::with('categoria')
            ->where('categoria_id', $produto->categoria_id)
            ->whereKeyNot($produto->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('produtos.show', compact('produto', 'relacionados'));
    }
}
