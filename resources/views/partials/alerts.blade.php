@if (session('sucesso'))
    <div class="alert alert-success">✅ <span>{{ session('sucesso') }}</span></div>
@endif

@if (session('erro'))
    <div class="alert alert-danger">⚠️ <span>{{ session('erro') }}</span></div>
@endif

@if ($errors->any() && ! request()->routeIs('*.create', '*.edit'))
    <div class="alert alert-danger">
        <span>⚠️</span>
        <div>
            <strong>Verifique os dados introduzidos:</strong>
            <ul>
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

@if (session('status'))
    <div class="alert alert-info">ℹ️ <span>{{ session('status') }}</span></div>
@endif
