@extends('layouts.app')

@section('titulo', 'Inicio · SIGEL')

@section('contenido')
    <h1>Bienvenido, {{ auth()->user()->nombre }}</h1>
    <p>Rol: {{ auth()->user()->rol->nombre }}</p>
@endsection
