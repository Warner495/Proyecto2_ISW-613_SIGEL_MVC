<label for="nombre">Nombre</label>
<input type="text" id="nombre" name="nombre" value="{{ old('nombre', $usuario->nombre ?? '') }}" maxlength="100" required>
@error('nombre') <span class="error-campo">{{ $message }}</span> @enderror

<label for="correo">Correo</label>
<input type="email" id="correo" name="correo" value="{{ old('correo', $usuario->correo ?? '') }}" maxlength="150" required>
@error('correo') <span class="error-campo">{{ $message }}</span> @enderror

<label for="rol_id">Rol</label>
<select id="rol_id" name="rol_id" required>
    <option value="">Seleccione…</option>
    @foreach ($roles as $rol)
        <option value="{{ $rol->id }}" @selected(old('rol_id', $usuario->rol_id ?? '') == $rol->id)>{{ $rol->nombre }}</option>
    @endforeach
</select>
@error('rol_id') <span class="error-campo">{{ $message }}</span> @enderror

<label for="password">Contraseña</label>
<input type="password" id="password" name="password" autocomplete="new-password">
<small>No aplica para profesores.@isset($usuario) Déjela vacía para mantener la actual.@endisset</small>
@error('password') <span class="error-campo">{{ $message }}</span> @enderror

<label for="password_confirmation">Confirmar contraseña</label>
<input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">

@isset($usuario)
    <label class="check">
        <input type="hidden" name="activo" value="0">
        <input type="checkbox" name="activo" value="1" @checked(old('activo', $usuario->activo))> Activo
    </label>
@endisset