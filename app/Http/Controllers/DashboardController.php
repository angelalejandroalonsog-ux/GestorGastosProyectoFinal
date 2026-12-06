<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->user();

        $fecha = now('America/Mexico_City');

        $mes = $fecha->locale('es')->translatedFormat('F Y');

        $gastos = $usuario->gastos()
            ->with('categorias')
            ->whereMonth('fecha', $fecha->month)
            ->whereYear('fecha', $fecha->year)
            ->get();

        $total = $gastos->sum('monto');

        $cantidad = $gastos->count();

        $promedio = $gastos->avg('monto') ?? 0;

        $mayor = $gastos->max('monto') ?? 0;

        $porCategoria = [];

        foreach ($gastos as $gasto) {

            foreach ($gasto->categorias as $categoria) {

                if (!isset($porCategoria[$categoria->nombre])) {
                    $porCategoria[$categoria->nombre] = 0;
                }

                $porCategoria[$categoria->nombre] += $gasto->monto;
            }
        }

        arsort($porCategoria);

        $ultimosGastos = $usuario->gastos()
            ->with('categorias')
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'mes',
            'total',
            'cantidad',
            'promedio',
            'mayor',
            'porCategoria',
            'ultimosGastos'
        ));
    }
}
