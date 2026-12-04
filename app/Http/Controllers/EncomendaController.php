<?php

namespace App\Http\Controllers;

use App\Models\Encomenda;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EncomendaController extends Controller
{
    public function index(Request $request): View
    {
        $encomendas = $request->user()
            ->encomendas()
            ->withCount('itens')
            ->latest()
            ->paginate(10);

        return view('encomendas.index', compact('encomendas'));
    }

    public function show(Request $request, Encomenda $encomenda): View
    {
        abort_unless($encomenda->user_id === $request->user()->id, 403, 'Esta encomenda não lhe pertence.');

        $encomenda->load('itens.produto');

        return view('encomendas.show', compact('encomenda'));
    }
}
