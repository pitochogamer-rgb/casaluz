<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="{{ route('home') }}" class="brand" style="color:#fff">
                    <span class="bulb">💡</span> Casa<span>Luz</span>
                </a>
                <p class="mt-2" style="max-width:34ch">
                    {{ config('casaluz.slogan') }}. Material certificado, aconselhamento técnico e entrega rápida.
                </p>
            </div>

            <div>
                <h4>Loja</h4>
                <a href="{{ route('produtos.index') }}">Todos os produtos</a>
                <a href="{{ route('categorias.index') }}">Categorias</a>
                <a href="{{ route('produtos.index', ['ordenar' => 'preco_asc']) }}">Mais baratos</a>
                <a href="{{ route('produtos.index', ['ordenar' => 'preco_desc']) }}">Mais caros</a>
            </div>

            <div>
                <h4>Conta</h4>
                @auth
                    <a href="{{ route('encomendas.index') }}">Minhas encomendas</a>
                    <a href="{{ route('carrinho.index') }}">Carrinho</a>
                @else
                    <a href="{{ route('login') }}">Entrar</a>
                    <a href="{{ route('register') }}">Criar conta</a>
                @endauth
                <a href="{{ route('contactos.index') }}">Contactos</a>
            </div>

            <div>
                <h4>Contactos</h4>
                <a href="mailto:{{ config('casaluz.email_contacto') }}">{{ config('casaluz.email_contacto') }}</a>
                <a href="tel:{{ str_replace(' ', '', config('casaluz.telefone')) }}">{{ config('casaluz.telefone') }}</a>
                <span class="small">{{ config('casaluz.morada') }}</span>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© {{ date('Y') }} CasaLuz · Projeto académico ACR — Laravel + MySQL</span>
            <span>Iluminação · Tomadas · Domótica</span>
        </div>
    </div>
</footer>
