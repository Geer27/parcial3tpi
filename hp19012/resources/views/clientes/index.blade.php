@extends('layout')

@section('content')
<h1>Clientes</h1>
<a href="{{ route('clientes.create') }}"><button>Nuevo Cliente</button></a>

<br><br>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Tipo Cliente</th>
            <th>Departamento</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($clientes as $cliente)
        <tr>
            <td>{{ $cliente->idcliente }}</td>
            <td>{{ $cliente->nombre }}</td>
            <td>{{ $cliente->telefono }}</td>
            <td>{{ $cliente->tipoCliente->descripcion_tipo }}</td>
            <td>{{ $cliente->departamento->nombredepartamento }}</td>
            <td>
                <a href="{{ route('clientes.show', $cliente) }}">Ver</a> |
                <a href="{{ route('clientes.edit', $cliente) }}">Editar</a> |
                <form method="POST" action="{{ route('clientes.destroy', $cliente) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Eliminar?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
