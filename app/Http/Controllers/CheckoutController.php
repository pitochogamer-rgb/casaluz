<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Encomenda;
use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $carrinho = session('carrinho', []);

        if (empty($carrinho)) {
            return redirect()->route('carrinho.index')->with('erro', 'O carrinho está vazio.');
        }

        if ($request->user()->isAdmin()) {
            return redirect()->route('carrinho.index')->with('erro', 'Os administradores não podem efetuar compras.');
        }

        $produtos = Produto::whereIn('id', array_keys($carrinho))->get()->keyBy('id');
        $itens = [];
        $total = 0;

        foreach ($carrinho as $id => $quantidade) {
            $produto = $produtos->get($id);
            if (! $produto) {
                continue;
            }
            $qtd = max(1, (int) $quantidade);
            $subtotal = round((float) $produto->preco * $qtd, 2);
            $total += $subtotal;
            $itens[] = ['produto' => $produto, 'quantidade' => $qtd, 'subtotal' => $subtotal];
        }

        return view('checkout.index', compact('itens', 'total'));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('carrinho.index')->with('erro', 'Os administradores não podem efetuar compras.');
        }

        $carrinho = session('carrinho', []);

        if (empty($carrinho)) {
            return redirect()->route('carrinho.index')->with('erro', 'O carrinho está vazio.');
        }

        $dados = $request->validated();

        $encomenda = DB::transaction(function () use ($carrinho, $dados, $user) {
            $produtos = Produto::whereIn('id', array_keys($carrinho))->lockForUpdate()->get()->keyBy('id');

            $encomenda = Encomenda::create([
                'user_id' => $user->id,
                'total' => 0,
                'morada' => $dados['morada'],
                'telefone' => $dados['telefone'] ?? null,
                'estado' => 'pendente',
            ]);

            $total = 0;

            foreach ($carrinho as $id => $quantidade) {
                $produto = $produtos->get($id);

                if (! $produto) {
                    continue;
                }

                $qtd = max(1, min((int) $quantidade, $produto->stock));

                if ($qtd < 1) {
                    continue;
                }

                $preco = (float) $produto->preco;
                $total += $preco * $qtd;

                $encomenda->itens()->create([
                    'produto_id' => $produto->id,
                    'quantidade' => $qtd,
                    'preco_unitario' => $preco,
                ]);

                $produto->decrement('stock', $qtd);
            }

            $encomenda->update(['total' => round($total, 2)]);

            return $encomenda;
        });

        session()->forget('carrinho');

        return redirect()
            ->route('encomendas.show', $encomenda)
            ->with('sucesso', 'Encomenda #'.$encomenda->id.' registada com sucesso!');
    }
}
