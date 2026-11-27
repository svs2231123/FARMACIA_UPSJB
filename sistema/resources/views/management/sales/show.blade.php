@extends('template.administrador')
@section('title', 'VENTAS')
@section('name_section', 'VENTAS')
@section('description', 'Detalle de venta')
@section('item_section', 'Detalle')
@section('section', 'Ventas')
@section('module', 'Gestión')
@section('content')
    {{-- Al imprimir solo se muestra el comprobante --}}
    <style>
        @media print {
            #sidebar, .app-header, .app-content nav, .app-content p.text-secondary { display: none !important; }
            #app-wrapper { height: auto; overflow: visible; }
            .main-wrapper, .app-content { overflow: visible !important; }
        }
    </style>

    <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary">
        <div class="card-header bg-white">
            <h6 class="text-uppercase mb-0">Comprobante de venta #{{ $sale->id }}</h6>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <div class="text-uppercase small text-muted">Cliente</div>
                    <div class="fw-medium">{{ $sale->customer->name }}</div>
                    <div class="small">DNI: {{ $sale->customer->dni }}</div>
                    <div class="small">Teléfono: {{ $sale->customer->phone ?? '-' }}</div>
                </div>
                <div class="col-12 col-md-6 text-md-end">
                    <div class="text-uppercase small text-muted">Fecha</div>
                    <div class="fw-medium">{{ $sale->date->format('d/m/Y H:i') }}</div>
                    <div class="small">Vendedor: {{ $sale->user->name ?? 'Sistema' }}</div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm table-hover w-100 bg-white">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-uppercase small">Nº</th>
                            <th class="text-start align-middle text-uppercase small">Medicamento</th>
                            <th class="text-center align-middle text-uppercase small">Cantidad</th>
                            <th class="text-end align-middle text-uppercase small">Precio unitario</th>
                            <th class="text-end align-middle text-uppercase small">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sale->details as $detail)
                            <tr>
                                <td class="text-center align-middle">{{ $loop->iteration }}</td>
                                <td class="text-start align-middle">{{ $detail->medicine->name }}</td>
                                <td class="text-center align-middle">{{ $detail->amount }}</td>
                                <td class="text-end align-middle">S/ {{ number_format($detail->unit_price, 2) }}</td>
                                <td class="text-end align-middle">S/ {{ number_format($detail->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end text-uppercase">Total general</th>
                            <th class="text-end">S/ {{ number_format($sale->total, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="d-print-none">
                <a href="{{ route('sales.index') }}" class="btn btn-secondary">Volver</a>
                <button type="button" class="btn btn-primary text-white" onclick="window.print()">Imprimir</button>
            </div>
        </div>
    </div>
@endsection
