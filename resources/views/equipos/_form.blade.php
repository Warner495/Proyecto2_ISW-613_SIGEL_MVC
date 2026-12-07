<label for="categoria_id">Categoría</label>
<select id="categoria_id" name="categoria_id" required>
    <option value="">Seleccione…</option>
    @foreach ($categorias as $categoria)
        <option value="{{ $categoria->id }}" @selected(old('categoria_id', $equipo->categoria_id ?? '') == $categoria->id)>{{ $categoria->nombre }}</option>
    @endforeach
</select>
@error('categoria_id') <span class="error-campo">{{ $message }}</span> @enderror

<label for="codigo">Código</label>
<input type="text" id="codigo" name="codigo" value="{{ old('codigo', $equipo->codigo ?? '') }}" maxlength="30" placeholder="LAP-004" required>
@error('codigo') <span class="error-campo">{{ $message }}</span> @enderror

<label for="nombre">Nombre</label>
<input type="text" id="nombre" name="nombre" value="{{ old('nombre', $equipo->nombre ?? '') }}" maxlength="100" required>
@error('nombre') <span class="error-campo">{{ $message }}</span> @enderror

<label for="descripcion">Descripción</label>
<textarea id="descripcion" name="descripcion" rows="3" maxlength="500">{{ old('descripcion', $equipo->descripcion ?? '') }}</textarea>
@error('descripcion') <span class="error-campo">{{ $message }}</span> @enderror