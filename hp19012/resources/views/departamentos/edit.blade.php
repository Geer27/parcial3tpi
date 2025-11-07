@extends('layout')

@section('content')
<h1>Editar Departamento</h1>

<form method="POST" action="{{ route('departamentos.update', $departamento) }}">
    @csrf
    @method('PUT')

    <label>Nombre:</label>
    <input type="text" name="nombredepartamento" value="{{ old('nombredepartamento', $departamento->nombredepartamento) }}" required>
    @error('nombredepartamento')<span class="error">{{ $message }}</span>@enderror

    <label>Codigo:</label>
    <input type="text" name="codigodepartamento" value="{{ old('codigodepartamento', $departamento->codigodepartamento) }}" required>
    @error('codigodepartamento')<span class="error">{{ $message }}</span>@enderror

    <button type="submit">Actualizar</button>
    <a href="{{ route('departamentos.index') }}"><button type="button">Cancelar</button></a>
</form>
@endsection
