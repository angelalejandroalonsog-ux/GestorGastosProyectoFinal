<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de gastos</title>
</head>
<body style="font-family: Arial, sans-serif; color: #222;">

    <h1>Gestor de Gastos</h1>

    <h2>Reporte mensual: {{ $mes }}</h2>

    <p>Hola, {{ $usuario->name }}.</p>

    <p>Estos son tus gastos registrados durante el mes.</p>

    <table style="width: 100%; border-collapse: collapse;"
           border="1" cellpadding="10">

        <thead style="background-color: #eeeeee;">
            <tr>
                <th>Fecha</th>
                <th>Descripción</th>
                <th>Forma de pago</th>
                <th>Categorías</th>
                <th>Monto</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($gastos as $gasto)

                <tr>
                    <td>{{ $gasto->fecha }}</td>
                    <td>{{ $gasto->descripcion }}</td>
                    <td>{{ ucfirst($gasto->forma_pago) }}</td>
                    <td>
                        {{ $gasto->categorias->pluck('nombre')->implode(', ') }}
                    </td>
                    <td>
                        ${{ number_format($gasto->monto, 2) }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5">
                        No tienes gastos registrados este mes.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <h2>Total: ${{ number_format($total, 2) }} MXN</h2>

    <hr>

    <p>Reporte generado por Gestor de Gastos.</p>

</body>
</html>
