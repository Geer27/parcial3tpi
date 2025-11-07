@extends('layout')

@section('content')
<h1>Departamentos</h1>
<a href="{{ route('departamentos.create') }}"><button>Nuevo Departamento</button></a>

<br><br>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Código</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($departamentos as $dept)
        <tr>
            <td>{{ $dept->iddepartamento }}</td>
            <td>{{ $dept->nombredepartamento }}</td>
            <td>{{ $dept->codigodepartamento }}</td>
            <td>
                <a href="{{ route('departamentos.show', $dept) }}">Ver</a> |
                <a href="{{ route('departamentos.edit', $dept) }}">Editar</a> |
                <form method="POST" action="{{ route('departamentos.destroy', $dept) }}" style="display:inline;">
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
