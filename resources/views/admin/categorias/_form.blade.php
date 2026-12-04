@php($categoria = $categoria ?? null)

<div class="form-grid">
    <div class="field">
        <label for="nome">Nome *</label>
        <input type="text" id="nome" name="nome" value="{{ old('nome', $categoria->nome ?? '') }}" required minlength="3" maxlength="80">
        @error('nome') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="icone">Ícone (emoji)</label>
        <input type="text" id="icone" name="icone" value="{{ old('icone', $categoria->icone ?? '') }}" maxlength="20" placeholder="💡">
        @error('icone') <span class="form-error">{{ $message }}</span> @enderror
    </div>

    <div class="field full">
        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" minlength="10" maxlength="1000">{{ old('descricao', $categoria->descricao ?? '') }}</textarea>
        @error('descricao') <span class="form-error">{{ $message }}</span> @enderror
    </div>
</div>
