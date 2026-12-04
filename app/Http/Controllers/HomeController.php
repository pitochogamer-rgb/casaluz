<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::withCount('produtos')->orderBy('nome')->get();
        $novidades = Produto::with('categoria')->latest()->take(8)->get();
        $destaques = Produto::with('categoria')->disponiveis()->inRandomOrder()->take(3)->get();
        $totalProdutos = Produto::disponiveis()->count();

        return view('home', compact('categorias', 'novidades', 'destaques', 'totalProdutos'));
    }
}
