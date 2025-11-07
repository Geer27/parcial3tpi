@extends('layout')

@section('content')
<h1>Editar Cliente</h1>

<form method="POST" action="{{ route('clientes.update', $cliente) }}">
    @csrf
    @method('PUT')

    <label>Nombre:</label>
    <input type="text" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" required>
    @error('nombre')<span class="error">{{ $message }}</span>@enderror

    <label>Telefono:</label>
    <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}" required>
    @error('telefono')<span class="error">{{ $message }}</span>@enderror

    <label>Tipo de Cliente:</label>
    <select name="idtipocliente" required>
        @foreach($tiposCliente as $tipo)
        <option value="{{ $tipo->idtipocliente }}" {{ old('idtipocliente', $cliente->idtipocliente) == $tipo->idtipocliente ? 'selected' : '' }}>
            {{ $tipo->descripcion_tipo }}
        </option>
        @endforeach
    </select>
    @error('idtipocliente')<span class="error">{{ $message }}</span>@enderror

    <label>Departamento:</label>
    <select name="iddepartamento" required>
        @foreach($departamentos as $dept)
        <option value="{{ $dept->iddepartamento }}" {{ old('iddepartamento', $cliente->iddepartamento) == $dept->iddepartamento ? 'selected' : '' }}>
            {{ $dept->nombredepartamento }}
        </option>
        @endforeach
    </select>
    @error('iddepartamento')<span class="error">{{ $message }}</span>@enderror

    <button type="submit">Actualizar</button>
    <a href="{{ route('clientes.index') }}"><button type="button">Cancelar</button></a>
</form>
@endsection
