@extends('layouts.app')

@section('titulo', 'Iniciar sesión · SIGEL')

@section('contenido')
    <div class="tarjeta login">
        <h1>SIGEL</h1>
        <p>Sistema de Gestión de Préstamo de Equipos de Laboratorio</p>

        @if ($errors->any())
            <div class="alerta error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <label for="correo">Correo</label>
            <input type="email" id="correo" name="correo" value="{{ old('correo') }}" maxlength="150" required autofocus>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>

            <label class="check">
                <input type="checkbox" name="recordarme" value="1"> Recordarme
            </label>

            <button type="submit">Ingresar</button>
        </form>
    </div>
@endsection
