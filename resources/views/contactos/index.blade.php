@extends('layouts.publico')

@section('titulo', 'Contactos · CasaLuz')

@section('conteudo')
<div class="breadcrumb">
    <a href="{{ route('home') }}">Início</a> <span>›</span> <span>Contactos</span>
</div>

<div class="page-head">
    <div>
        <h1>Fale connosco</h1>
        <p class="muted">Dúvidas técnicas, disponibilidade de stock ou apoio a uma instalação — estamos aqui.</p>
    </div>
</div>

<div class="contact-layout">
    <div>
        <div class="contact-info">
            <div class="item">
                <span class="ic">📍</span>
                <div><strong>Loja física</strong><span>{{ config('casaluz.morada') }}</span></div>
            </div>
            <div class="item">
                <span class="ic">📞</span>
                <div><strong>Telefone</strong><span>{{ config('casaluz.telefone') }}</span></div>
            </div>
            <div class="item">
                <span class="ic">✉️</span>
                <div><strong>Email</strong><span>{{ config('casaluz.email_contacto') }}</span></div>
            </div>
            <div class="item">
                <span class="ic">🕒</span>
                <div><strong>Horário</strong><span>{{ config('casaluz.horario') }}</span></div>
            </div>
        </div>

        <div class="contact-map">
            <strong>Ajuda a escolher a lâmpada certa</strong>
            <p class="mt-1" style="margin-bottom:0">
                Diga-nos a divisão, o tipo de casquilho e a luz que prefere (quente ou neutra) e ajudamos
                a escolher a solução certa. Orçamentos sem compromisso.
            </p>
        </div>
    </div>

    <div class="card-panel">
        <h2>Enviar mensagem</h2>
        <p class="small muted">Respondemos normalmente em menos de 24 horas úteis.</p>

        <form method="POST" action="{{ route('contactos.enviar') }}">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="nome">Nome *</label>
                    <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required>
                    @error('nome') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="field full">
                    <label for="assunto">Assunto *</label>
                    <input type="text" id="assunto" name="assunto" value="{{ old('assunto') }}" required>
                    @error('assunto') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="field full">
                    <label for="mensagem">Mensagem *</label>
                    <textarea id="mensagem" name="mensagem" required>{{ old('mensagem') }}</textarea>
                    @error('mensagem') <span class="form-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <button class="btn mt-2" type="submit">Enviar mensagem</button>
        </form>
    </div>
</div>
@endsection
