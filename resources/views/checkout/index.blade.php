@extends('layouts.publico')

@section('titulo', 'Finalizar encomenda · CasaLuz')

@section('conteudo')
<div class="breadcrumb">
    <a href="{{ route('home') }}">Início</a> <span>›</span>
    <a href="{{ route('carrinho.index') }}">Carrinho</a> <span>›</span>
    <span>Finalizar</span>
</div>

<div class="page-head">
    <div>
        <h1>Finalizar encomenda</h1>
        <p class="muted">Confirme os dados de entrega para registar a encomenda.</p>
    </div>
</div>

<div class="cart-layout">
    <div class="card-panel">
        <h3>Dados de entrega</h3>

        <form method="POST" action="{{ route('checkout.store') }}">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label>Cliente</label>
                    <input type="text" value="{{ auth()->user()->name }}" disabled>
                </div>

                <div class="field">
                    <label>Email</label>
                    <input type="email" value="{{ auth()->user()->email }}" disabled>
                </div>

                <div class="field full">
                    <label for="morada">Morada de entrega *</label>
                    <input type="text" id="morada" name="morada" value="{{ old('morada') }}" placeholder="Rua, número, código postal, localidade" required>
                    @error('morada') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="telefone">Telefone</label>
                    <input type="tel" id="telefone" name="telefone" value="{{ old('telefone') }}" placeholder="912 345 678">
                    @error('telefone') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label>Método de pagamento</label>
                    <select disabled>
                        <option>Pagamento na entrega</option>
                    </select>
                    <span class="form-help">Projeto académico: não há pagamento real.</span>
                </div>
            </div>

            <button class="btn mt-2" type="submit">Confirmar encomenda</button>
            <a href="{{ route('carrinho.index') }}" class="btn btn-outline mt-2">Voltar ao carrinho</a>
        </form>
    </div>

    <aside class="summary">
        <h3>Resumo ({{ count($itens) }} artigo{{ count($itens) === 1 ? '' : 's' }})</h3>

        @foreach ($itens as $item)
            <div class="summary-line">
                <span>{{ $item['quantidade'] }}× {{ \Illuminate\Support\Str::limit($item['produto']->nome, 24) }}</span>
                <span>{{ number_format($item['subtotal'], 2, ',', '.') }} €</span>
            </div>
        @endforeach

        <div class="summary-line">
            <span>Portes</span>
            <span>{{ $total >= 50 ? 'Grátis' : '4,90 €' }}</span>
        </div>

        <div class="summary-total">
            <span>Total</span>
            <span>{{ number_format($total >= 50 ? $total : $total + 4.90, 2, ',', '.') }} €</span>
        </div>
    </aside>
</div>
@endsection
