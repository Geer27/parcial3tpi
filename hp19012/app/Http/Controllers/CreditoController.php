<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CreditoController extends Controller
{
    public function index()
    {
        return view('credito.index');
    }

    public function calcular(Request $request)
    {
        $request->validate([
            'capital' => 'required|numeric|min:0',
            'tasa' => 'required|numeric|min:0',
            'meses' => 'required|integer|min:1'
        ]);

        $P = $request->capital;
        $i = $request->tasa / 100;
        $n = $request->meses;

        $cuota = $P * ($i * pow(1 + $i, $n)) / (pow(1 + $i, $n) - 1);

        $tabla = [];
        $saldo = $P;

        for ($mes = 1; $mes <= $n; $mes++) {
            $interes = $saldo * $i;
            $capital_abonado = $cuota - $interes;
            $saldo -= $capital_abonado;

            $tabla[] = [
                'mes' => $mes,
                'cuota' => number_format($cuota, 2),
                'intereses' => number_format($interes, 2),
                'capital' => number_format($capital_abonado, 2),
                'saldo' => number_format($saldo, 2)
            ];
        }

        return view('credito.resultado', compact('tabla', 'P', 'i', 'n'));
    }
}
