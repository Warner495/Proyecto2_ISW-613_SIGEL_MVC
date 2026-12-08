<label for="nombre">Nombre</label>
<input type="text" id="nombre" name="nombre" value="{{ old('nombre', $proveedor->nombre ?? '') }}" maxlength="120" required>
@error('nombre') <span class="error-campo">{{ $message }}</span> @enderror

<label for="contacto">Persona de contacto</label>
<input type="text" id="contacto" name="contacto" value="{{ old('contacto', $proveedor->contacto ?? '') }}" maxlength="100">
@error('contacto') <span class="error-campo">{{ $message }}</span> @enderror

<label for="telefono">Teléfono</label>
<input type="text" id="telefono" name="telefono" value="{{ old('telefono', $proveedor->telefono ?? '') }}" maxlength="20">
@error('telefono') <span class="error-campo">{{ $message }}</span> @enderror

<label for="correo">Correo</label>
<input type="email" id="correo" name="correo" value="{{ old('correo', $proveedor->correo ?? '') }}" maxlength="150">
@error('correo') <span class="error-campo">{{ $message }}</span> @enderror

<label for="direccion">Dirección</label>
<input type="text" id="direccion" name="direccion" value="{{ old('direccion', $proveedor->direccion ?? '') }}" maxlength="255">
@error('direccion') <span class="error-campo">{{ $message }}</span> @enderror

<label for="descripcion">Información general</label>
<textarea id="descripcion" name="descripcion" rows="3" maxlength="500">{{ old('descripcion', $proveedor->descripcion ?? '') }}</textarea>
@error('descripcion') <span class="error-campo">{{ $message }}</span> @enderror