@extends('layout')

@section('content')
<h1>Sistema HP19012</h1>
<p>Examen Parcial</p>
<ul>
    <li><a href="{{ route('credito.index') }}">Ejercicio 1: Simulador de Creditos</a></li>
    <li><a href="{{ route('departamentos.index') }}">Ejercicio 2: Gestion de Departamentos</a></li>
    <li><a href="{{ route('clientes.index') }}">Ejercicio 2: Gestión de Clientes</a></li>
</ul>
@endsection
