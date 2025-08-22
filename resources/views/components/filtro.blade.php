<label for="{{ $id }}" class="form-label">{{ $tipo }}:</label>
<select id="{{ $id }}" class="form-select">
    <option value="">{{ $tipo === 'Categoria' ? 'Todas as Categorias' : 'Qualquer Preço' }}</option>
    @foreach ($opcoes as $value => $label)
        <option value="{{ is_string($value) ? $value : $label }}">
            {{ is_string($value) ? $label : $label }}
        </option>
    @endforeach
</select>