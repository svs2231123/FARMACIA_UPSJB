<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de ventas</title>
    {{-- DomPDF entiende CSS sencillo; DejaVu Sans muestra tildes y eñes --}}
    <style>
        body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 18px; margin: 0; text-align: center; }
        h2 { font-size: 13px; margin: 18px 0 6px; }
        .periodo { text-align: center; color: #555; margin: 4px 0 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 4px 6px; }
        th { background: #eee; text-align: left; }
        .der { text-align: right; }
        .cen { text-align: center; }
    </style>
</head>
<body>
    <h1>FARMACIA SAN JUAN</h1>
    <div class="periodo">
        Reporte de ventas {{ $periodo }}:
        {{ \Carbon\Carbon::parse($fecha_inicio)->format('d/m/Y') }}
        al {{ \Carbon\Carbon::parse($fecha_fin)->format('d/m/Y') }}
        <br>Generado el {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <tr>
            <th class="cen">Total vendido</th>
            <th class="cen">Nº de ventas</th>
            <th class="cen">Ticket promedio</th>
        </tr>
        <tr>
            <td class="cen">S/ {{ number_format($totalVendido, 2) }}</td>
            <td class="cen">{{ $cantidadVentas }}</td>
            <td class="cen">S/ {{ number_format($ticketPromedio, 2) }}</td>
        </tr>
    </table>

    <h2>Ventas del periodo</h2>
    <table>
        <thead>
            <tr>
                <th>Venta</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Vendedor</th>
                <th class="der">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ventas as $sale)
                <tr>
                    <td>#{{ $sale->id }}</td>
                    <td>{{ $sale->date->format('d/m/Y H:i') }}</td>
                    <td>{{ $sale->customer->name }}</td>
                    <td>{{ $sale->user->name ?? 'Sistema' }}</td>
                    <td class="der">S/ {{ number_format($sale->total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="cen">No hay ventas en este periodo.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Top 5 medicamentos más vendidos</h2>
    <table>
        <thead>
            <tr>
                <th>Medicamento</th>
                <th class="cen">Unidades</th>
                <th class="der">Importe</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($topMedicamentos as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td class="cen">{{ $item->total_cantidad }}</td>
                    <td class="der">S/ {{ number_format($item->total_subtotal, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="cen">No hay ventas en este periodo.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
