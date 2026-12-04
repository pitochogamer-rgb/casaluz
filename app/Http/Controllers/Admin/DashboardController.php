<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Encomenda;
use App\Models\Produto;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totais = [
            'produtos' => Produto::count(),
            'categorias' => Categoria::count(),
            'encomendas' => Encomenda::count(),
            'utilizadores' => User::count(),
            'stock_baixo' => Produto::where('stock', '<=', 3)->count(),
        ];

        $ultimasEncomendas = Encomenda::with('user')->latest()->take(6)->get();
        $stockBaixo = Produto::with('categoria')->where('stock', '<=', 3)->orderBy('stock')->take(6)->get();

        return view('admin.dashboard', compact('totais', 'ultimasEncomendas', 'stockBaixo'));
    }
}
