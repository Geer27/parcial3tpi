@extends('layout')

@section('content')
<h1>Tabla de Amortización</h1>

<h3>Datos del Credito</h3>
<p>Capital: ${{ number_format($P, 2) }}</p>
<p>Tasa: {{ ($i * 100) }}%</p>
<p>Meses: {{ $n }}</p>

<table>
    <thead>
        <tr>
            <th>Mes</th>
            <th>Cuota</th>
            <th>Intereses</th>
            <th>Capital</th>
            <th>Saldo Pendiente</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tabla as $fila)
        <tr>
            <td>{{ $fila['mes'] }}</td>
            <td>${{ $fila['cuota'] }}</td>
            <td>${{ $fila['intereses'] }}</td>
            <td>${{ $fila['capital'] }}</td>
            <td>${{ $fila['saldo'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>
<a href="{{ route('credito.index') }}"><button>Nueva Simulación</button></a>
@endsection
