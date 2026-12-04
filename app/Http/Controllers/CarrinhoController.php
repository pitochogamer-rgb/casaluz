<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarrinhoController extends Controller
{
    public function index(): View
    {
        $itens = $this->itens();
        $total = collect($itens)->sum('subtotal');

        return view('carrinho.index', compact('itens', 'total'));
    }

    public function adicionar(Request $request, Produto $produto): RedirectResponse
    {
        if ($request->user()->isAdmin()) {
            return back()->with('erro', 'Os administradores não podem efetuar compras.');
        }

        if ($produto->stock < 1) {
            return back()->with('erro', 'Este produto está sem stock de momento.');
        }

        $quantidade = max(1, (int) $request->input('quantidade', 1));
        $carrinho = session('carrinho', []);
        $atual = (int) ($carrinho[$produto->id] ?? 0);
        $carrinho[$produto->id] = min($atual + $quantidade, $produto->stock);

        session(['carrinho' => $carrinho]);

        return back()->with('sucesso', '«'.$produto->nome.'» foi adicionado ao carrinho.');
    }

    public function atualizar(Request $request, Produto $produto): RedirectResponse
    {
        $quantidade = (int) $request->input('quantidade', 1);
        $carrinho = session('carrinho', []);

        if ($quantidade < 1) {
            unset($carrinho[$produto->id]);
        } else {
            $carrinho[$produto->id] = min($quantidade, max($produto->stock, 1));
        }

        session(['carrinho' => $carrinho]);

        return redirect()->route('carrinho.index')->with('sucesso', 'Carrinho atualizado.');
    }

    public function remover(Produto $produto): RedirectResponse
    {
        $carrinho = session('carrinho', []);
        unset($carrinho[$produto->id]);
        session(['carrinho' => $carrinho]);

        return redirect()->route('carrinho.index')->with('sucesso', 'Produto removido do carrinho.');
    }

    public function limpar(): RedirectResponse
    {
        session()->forget('carrinho');

        return redirect()->route('carrinho.index')->with('sucesso', 'Carrinho esvaziado.');
    }

    /**
     * Constrói os itens do carrinho a partir da sessão e da base de dados.
     *
     * @return array<int, array{produto: Produto, quantidade: int, subtotal: float}>
     */
    private function itens(): array
    {
        $carrinho = session('carrinho', []);

        if (empty($carrinho)) {
            return [];
        }

        $produtos = Produto::with('categoria')->whereIn('id', array_keys($carrinho))->get()->keyBy('id');
        $itens = [];

        foreach ($carrinho as $id => $quantidade) {
            $produto = $produtos->get($id);

            if (! $produto) {
                continue;
            }

            $qtd = max(1, (int) $quantidade);

            $itens[] = [
                'produto' => $produto,
                'quantidade' => $qtd,
                'subtotal' => round((float) $produto->preco * $qtd, 2),
            ];
        }

        return $itens;
    }
}
