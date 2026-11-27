{{-- data-type="s" guarda texto (un nombre nunca se toma como fórmula); "n" guarda números --}}
@php $titulo = 'font-weight: bold; background-color: #dddddd;'; @endphp
<table>
    <tr><th colspan="5" style="font-weight: bold;">FARMACIA SAN JUAN</th></tr>
    <tr>
        <td colspan="5">
            Reporte de ventas {{ $periodo }}: {{ \Carbon\Carbon::parse($fecha_inicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fecha_fin)->format('d/m/Y') }}
        </td>
    </tr>
    <tr><td></td></tr>

    <tr>
        <th colspan="4" style="{{ $titulo }}">Total vendido (S/)</th>
        <td data-type="n" data-format="0.00">{{ number_format($totalVendido, 2, '.', '') }}</td>
    </tr>
    <tr>
        <th colspan="4" style="{{ $titulo }}">Nº de ventas</th>
        <td data-type="n">{{ $cantidadVentas }}</td>
    </tr>
    <tr>
        <th colspan="4" style="{{ $titulo }}">Ticket promedio (S/)</th>
        <td data-type="n" data-format="0.00">{{ number_format($ticketPromedio, 2, '.', '') }}</td>
    </tr>
    <tr><td></td></tr>

    <tr><th colspan="5" style="font-weight: bold;">Ventas del periodo</th></tr>
    <tr>
        <th style="{{ $titulo }}">Venta</th>
        <th style="{{ $titulo }}">Fecha</th>
        <th style="{{ $titulo }}">Cliente</th>
        <th style="{{ $titulo }}">Vendedor</th>
        <th style="{{ $titulo }}">Total (S/)</th>
    </tr>
    @forelse ($ventas as $sale)
        <tr>
            <td data-type="n">{{ $sale->id }}</td>
            <td data-type="s">{{ $sale->date->format('d/m/Y H:i') }}</td>
            <td data-type="s">{{ $sale->customer->name }}</td>
            <td data-type="s">{{ $sale->user->name ?? 'Sistema' }}</td>
            <td data-type="n" data-format="0.00">{{ number_format($sale->total, 2, '.', '') }}</td>
        </tr>
    @empty
        <tr><td colspan="5">No hay ventas en este periodo.</td></tr>
    @endforelse
    <tr><td></td></tr>

    <tr><th colspan="5" style="font-weight: bold;">Top 5 medicamentos más vendidos</th></tr>
    <tr>
        <th colspan="3" style="{{ $titulo }}">Medicamento</th>
        <th style="{{ $titulo }}">Unidades</th>
        <th style="{{ $titulo }}">Importe (S/)</th>
    </tr>
    @forelse ($topMedicamentos as $item)
        <tr>
            <td colspan="3" data-type="s">{{ $item->name }}</td>
            <td data-type="n">{{ $item->total_cantidad }}</td>
            <td data-type="n" data-format="0.00">{{ number_format($item->total_subtotal, 2, '.', '') }}</td>
        </tr>
    @empty
        <tr><td colspan="5">No hay ventas en este periodo.</td></tr>
    @endforelse
    <tr><td></td></tr>

    <tr><th colspan="5" style="font-weight: bold;">Inventario actual por categoría</th></tr>
    <tr>
        <th colspan="3" style="{{ $titulo }}">Categoría</th>
        <th style="{{ $titulo }}">Productos</th>
        <th style="{{ $titulo }}">Unidades</th>
    </tr>
    @foreach ($categorias as $category)
        <tr>
            <td colspan="3" data-type="s">{{ $category->name }}</td>
            <td data-type="n">{{ $category->medicines_count }}</td>
            <td data-type="n">{{ $category->medicines_sum_stock ?? 0 }}</td>
        </tr>
    @endforeach
</table>
