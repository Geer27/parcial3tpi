@extends('layout')

@section('content')
<h1>Detalle Departamento</h1>

<p><strong>ID:</strong> {{ $departamento->iddepartamento }}</p>
<p><strong>Nombre:</strong> {{ $departamento->nombredepartamento }}</p>
<p><strong>Código:</strong> {{ $departamento->codigodepartamento }}</p>

<a href="{{ route('departamentos.edit', $departamento) }}"><button>Editar</button></a>
<a href="{{ route('departamentos.index') }}"><button>Volver</button></a>
@endsection
