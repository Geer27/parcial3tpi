@extends('layout')

@section('content')
<h1>Nuevo Cliente</h1>

<form method="POST" action="{{ route('clientes.store') }}">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="nombre" value="{{ old('nombre') }}" required>
    @error('nombre')<span class="error">{{ $message }}</span>@enderror

    <label>Telefono:</label>
    <input type="text" name="telefono" value="{{ old('telefono') }}" required>
    @error('telefono')<span class="error">{{ $message }}</span>@enderror

    <label>Tipo de Cliente:</label>
    <select name="idtipocliente" required>
        <option value="">Seleccione...</option>
        @foreach($tiposCliente as $tipo)
        <option value="{{ $tipo->idtipocliente }}" {{ old('idtipocliente') == $tipo->idtipocliente ? 'selected' : '' }}>
            {{ $tipo->descripcion_tipo }}
        </option>
        @endforeach
    </select>
    @error('idtipocliente')<span class="error">{{ $message }}</span>@enderror

    <label>Departamento:</label>
    <select name="iddepartamento" required>
        <option value="">Seleccione...</option>
        @foreach($departamentos as $dept)
        <option value="{{ $dept->iddepartamento }}" {{ old('iddepartamento') == $dept->iddepartamento ? 'selected' : '' }}>
            {{ $dept->nombredepartamento }}
        </option>
        @endforeach
    </select>
    @error('iddepartamento')<span class="error">{{ $message }}</span>@enderror

    <button type="submit">Guardar</button>
    <a href="{{ route('clientes.index') }}"><button type="button">Cancelar</button></a>
</form>
@endsection
