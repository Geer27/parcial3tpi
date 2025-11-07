@extends('layout')

@section('content')
<h1>Nuevo Departamento</h1>

<form method="POST" action="{{ route('departamentos.store') }}">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="nombredepartamento" value="{{ old('nombredepartamento') }}" required>
    @error('nombredepartamento')<span class="error">{{ $message }}</span>@enderror

    <label>Codigo:</label>
    <input type="text" name="codigodepartamento" value="{{ old('codigodepartamento') }}" required>
    @error('codigodepartamento')<span class="error">{{ $message }}</span>@enderror

    <button type="submit">Guardar</button>
    <a href="{{ route('departamentos.index') }}"><button type="button">Cancelar</button></a>
</form>
@endsection
