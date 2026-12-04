@php($produto = $produto ?? null)

<div class="form-grid">
    <div class="field full">
        <label for="nome">Nome do produto *</label>
        <input type="text" id="nome" name="nome" value="{{ old('nome', $produto->nome ?? '') }}" required maxlength="120">
        @error('nome') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="categoria_id">Categoria *</label>
        <select id="categoria_id" name="categoria_id" required>
            <option value="">Escolher categoria…</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected((string) old('categoria_id', $produto->categoria_id ?? '') === (string) $categoria->id)>
                    {{ $categoria->nome }}
                </option>
            @endforeach
        </select>
        @error('categoria_id') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="marca">Marca</label>
        <input type="text" id="marca" name="marca" value="{{ old('marca', $produto->marca ?? '') }}" maxlength="80">
        @error('marca') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field full">
        <label for="descricao_curta">Descrição curta *</label>
        <input type="text" id="descricao_curta" name="descricao_curta" value="{{ old('descricao_curta', $produto->descricao_curta ?? '') }}" required minlength="10" maxlength="180">
        <span class="form-help">Uma linha que aparece nas listagens (10 a 180 caracteres).</span>
        @error('descricao_curta') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field full">
        <label for="descricao">Descrição completa *</label>
        <textarea id="descricao" name="descricao" required minlength="30">{{ old('descricao', $produto->descricao ?? '') }}</textarea>
        @error('descricao') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="preco">Preço (€) *</label>
        <input type="number" id="preco" name="preco" step="0.01" min="0.01" value="{{ old('preco', $produto->preco ?? '') }}" required>
        @error('preco') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="stock">Stock *</label>
        <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $produto->stock ?? 0) }}" required>
        @error('stock') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="potencia_w">Potência (W)</label>
        <input type="number" id="potencia_w" name="potencia_w" min="0" value="{{ old('potencia_w', $produto->potencia_w ?? '') }}">
        @error('potencia_w') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="temperatura_cor_k">Temperatura de cor (K)</label>
        <input type="number" id="temperatura_cor_k" name="temperatura_cor_k" min="1000" max="12000" value="{{ old('temperatura_cor_k', $produto->temperatura_cor_k ?? '') }}">
        @error('temperatura_cor_k') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="casquilho">Casquilho</label>
        <input type="text" id="casquilho" name="casquilho" value="{{ old('casquilho', $produto->casquilho ?? '') }}" placeholder="E27, GU10, E14…" maxlength="20">
        @error('casquilho') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="voltagem">Voltagem</label>
        <input type="text" id="voltagem" name="voltagem" value="{{ old('voltagem', $produto->voltagem ?? '') }}" placeholder="230V" maxlength="30">
        @error('voltagem') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="imagem">Imagem (upload)</label>
        <input type="file" id="imagem" name="imagem" accept=".jpg,.jpeg,.png,.webp">
        <span class="form-help">JPG, PNG ou WEBP · máximo 2 MB.</span>
        @error('imagem') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="imagem_url">Ou endereço da imagem</label>
        <input type="text" id="imagem_url" name="imagem_url" value="{{ old('imagem_url', $produto->imagem_url ?? '') }}" maxlength="255" placeholder="https://… ou storage/produtos/ficheiro.jpg">
        @error('imagem_url') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    @if (! empty($produto?->imagem_url))
        <div class="field full">
            <label>Imagem atual</label>
            <img src="{{ $produto->imagem }}" alt="" style="max-width:220px;border-radius:10px;border:1px solid var(--line)">
        </div>
    @endif
</div>
