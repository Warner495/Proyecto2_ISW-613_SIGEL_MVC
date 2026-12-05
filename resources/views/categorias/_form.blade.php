<label for="nombre">Nombre</label>
<input type="text" id="nombre" name="nombre" value="{{ old('nombre', $categoria->nombre ?? '') }}" maxlength="80" required>
@error('nombre') <span class="error-campo">{{ $message }}</span> @enderror

<label for="dias_max_prestamo">Días máximos de préstamo</label>
<input type="number" id="dias_max_prestamo" name="dias_max_prestamo" min="1" max="90" value="{{ old('dias_max_prestamo', $categoria->dias_max_prestamo ?? 7) }}" required>
@error('dias_max_prestamo') <span class="error-campo">{{ $message }}</span> @enderror