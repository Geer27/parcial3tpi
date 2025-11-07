@extends('layout')

@section('content')
<h1>Simulador de Creditos</h1>

<form method="POST" action="{{ route('credito.calcular') }}">
    @csrf

    <label>Capital del prestamo:</label>
    <input type="number" step="0.01" name="capital" value="{{ old('capital') }}" required>
    @error('capital')<span class="error">{{ $message }}</span>@enderror

    <label>Tasa de interes mensual (%):</label>
    <input type="number" step="0.01" name="tasa" value="{{ old('tasa') }}" required>
    @error('tasa')<span class="error">{{ $message }}</span>@enderror

    <label>Numero de cuotas (meses):</label>
    <input type="number" name="meses" value="{{ old('meses') }}" required>
    @error('meses')<span class="error">{{ $message }}</span>@enderror

    <button type="submit">Calcular</button>
</form>
@endsection
