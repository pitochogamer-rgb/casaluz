<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::withCount('produtos')->orderBy('nome')->get();

        return view('categorias.index', compact('categorias'));
    }

    public function show(Request $request, Categoria $categoria): View
    {
        $ordenar = (string) $request->query('ordenar', 'recentes');

        $produtos = $categoria->produtos()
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

        return view('categorias.show', compact('categoria', 'produtos', 'ordenar'));
    }
}
