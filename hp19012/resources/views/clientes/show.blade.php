@extends('layout')

@section('content')
<h1>Detalle Cliente</h1>

<p><strong>ID:</strong> {{ $cliente->idcliente }}</p>
<p><strong>Nombre:</strong> {{ $cliente->nombre }}</p>
<p><strong>Telefono:</strong> {{ $cliente->telefono }}</p>
<p><strong>Tipo:</strong> {{ $cliente->tipoCliente->descripcion_tipo }}</p>
<p><strong>Departamento:</strong> {{ $cliente->departamento->nombredepartamento }}</p>

<a href="{{ route('clientes.edit', $cliente) }}"><button>Editar</button></a>
<a href="{{ route('clientes.index') }}"><button>Volver</button></a>
@endsection
