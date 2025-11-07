<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Departamento;
use App\Models\TipoCliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::with(['tipoCliente', 'departamento'])->get();
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        $departamentos = Departamento::all();
        $tiposCliente = TipoCliente::all();
        return view('clientes.create', compact('departamentos', 'tiposCliente'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:500',
            'telefono' => 'required|max:100',
            'idtipocliente' => 'required|exists:tipo_cliente,idtipocliente',
            'iddepartamento' => 'required|exists:departamentos,iddepartamento'
        ]);

        Cliente::create($request->all());
        return redirect()->route('clientes.index');
    }

    public function show(Cliente $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        $departamentos = Departamento::all();
        $tiposCliente = TipoCliente::all();
        return view('clientes.edit', compact('cliente', 'departamentos', 'tiposCliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nombre' => 'required|max:500',
            'telefono' => 'required|max:100',
            'idtipocliente' => 'required|exists:tipo_cliente,idtipocliente',
            'iddepartamento' => 'required|exists:departamentos,iddepartamento'
        ]);

        $cliente->update($request->all());
        return redirect()->route('clientes.index');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return redirect()->route('clientes.index');
    }
}
