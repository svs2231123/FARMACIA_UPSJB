@extends('template.administrador')
@section('title', 'REPORTES')
@section('name_section', 'REPORTES')
@section('description', 'Reportes de ventas e inventario')
@section('item_section', 'Inicio')
@section('section', 'Reportes')
@section('module', 'Principal')
@section('content')
    {{-- Al imprimir se ocultan el menú y los botones, y se muestra todo el contenido --}}
    <style>
        @media print {
            #sidebar, .app-header, .app-content nav { display: none !important; }
            #app-wrapper { height: auto; overflow: visible; }
            .main-wrapper, .app-content { overflow: visible !important; }
            .card { box-shadow: none !important; }
            .badge { border: 1px solid #000; color: #000 !important; }
        }
    </style>

    {{-- Filtros por periodo (GET) → ReportController@index --}}
    <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary mb-3 d-print-none">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                {{-- Periodos rápidos --}}
                <div class="btn-group" role="group" aria-label="Periodo del reporte">
                    @foreach (['diario' => 'Diario', 'semanal' => 'Semanal','mensual' => 'Mensual', 'anual' => 'Anual'] as $valor => $texto)
                        <a href="{{ route('reports.index', ['periodo' => $valor]) }}"
                            class="btn btn-outline-dark {{ $periodo === $valor ? 'active' : '' }}">
                            {{ $texto }}
                        </a>
                    @endforeach
                </div>
                {{-- Las exportaciones conservan los filtros activos --}}
                <div class="d-flex gap-2">
                    <a href="{{ route('reports.export.pdf', request()->query()) }}" class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Exportar PDF
                    </a>
                    <a href="{{ route('reports.export.excel', request()->query()) }}" class="btn btn-success">
                        <i class="bi bi-file-earmark-excel me-1"></i>Exportar Excel
                    </a>
                </div>
            </div>

            {{-- Rango personalizado --}}
            <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end">
                <input type="hidden" name="periodo" value="personalizado">
                <div class="col-12 col-md-3">
                    <label for="fecha_inicio" class="form-label small">Fecha inicio</label>
                    <input type="date" name="fecha_inicio" id="fecha_inicio" value="{{ $fecha_inicio }}"
                        class="form-control @error('fecha_inicio') is-invalid @enderror">
                    @error('fecha_inicio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 col-md-3">
                    <label for="fecha_fin" class="form-label small">Fecha fin</label>
                    <input type="date" name="fecha_fin" id="fecha_fin" value="{{ $fecha_fin }}"
                        class="form-control @error('fecha_fin') is-invalid @enderror">
                    @error('fecha_fin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-funnel me-1"></i>Filtrar
                    </button>
                    @if (request()->anyFilled(['periodo', 'fecha_inicio', 'fecha_fin']))
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-danger" title="Restablecer fechas">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
                <div class="col-auto ms-md-auto">
                    <button type="button" class="btn btn-primary text-white" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i>Imprimir reporte
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if ($fecha_inicio > $fecha_fin)
        <div class="alert alert-warning">La fecha de inicio es posterior a la fecha fin.</div>
    @endif

    <h6 class="text-uppercase small text-muted mb-3">
        Periodo: {{ \Carbon\Carbon::parse($fecha_inicio)->format('d/m/Y') }}
        al {{ \Carbon\Carbon::parse($fecha_fin)->format('d/m/Y') }}
    </h6>

    {{-- Resumen del periodo --}}
    <div class="row g-3 mb-3">
        <div class="col-4">
            <div class="card bg-white border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-uppercase small text-muted">Total vendido</div>
                    <div class="fs-4 fw-bold">S/ {{ number_format($totalVendido, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card bg-white border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-uppercase small text-muted">Nº de operaciones</div>
                    <div class="fs-4 fw-bold">{{ $cantidadVentas }}</div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="card bg-white border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-uppercase small text-muted">Ticket promedio</div>
                    <div class="fs-4 fw-bold">S/ {{ number_format($ticketPromedio, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Reporte 1: detalle de ventas --}}
    <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary mb-3">
        <div class="card-header bg-white">
            <h6 class="text-uppercase mb-0">Detalle de ventas del periodo</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover w-100 bg-white">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-uppercase small">Nº</th>
                            <th class="text-start align-middle text-uppercase small">Fecha</th>
                            <th class="text-start align-middle text-uppercase small">Cliente</th>
                            <th class="text-start align-middle text-uppercase small">Vendedor</th>
                            <th class="text-end align-middle text-uppercase small">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ventas as $sale)
                            <tr>
                                <td class="text-center align-middle">{{ $loop->iteration }}</td>
                                <td class="text-start align-middle">{{ $sale->date->format('d/m/Y H:i') }}</td>
                                <td class="text-start align-middle">{{ $sale->customer->name }}</td>
                                <td class="text-start align-middle">{{ $sale->user->name ?? 'Sistema' }}</td>
                                <td class="text-end align-middle">S/ {{ number_format($sale->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No hay ventas en este periodo.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($cantidadVentas > 0)
                        <tbody>
                            <tr>
                                <th colspan="4" class="text-end text-uppercase">Total recaudado</th>
                                <th class="text-end">S/ {{ number_format($totalVendido, 2) }}</th>
                            </tr>
                        </tbody>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Reporte 2: top 5 medicamentos --}}
        <div class="col-12 col-lg-6">
            <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary h-100">
                <div class="card-header bg-white">
                    <h6 class="text-uppercase mb-0">Top 5 medicamentos más vendidos</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover w-100 bg-white">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle text-uppercase small">Nº</th>
                                    <th class="text-start align-middle text-uppercase small">Medicamento</th>
                                    <th class="text-center align-middle text-uppercase small">Unidades</th>
                                    <th class="text-end align-middle text-uppercase small">Importe</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topMedicamentos as $item)
                                    <tr>
                                        <td class="text-center align-middle">{{ $loop->iteration }}</td>
                                        <td class="text-start align-middle">{{ $item->name }}</td>
                                        <td class="text-center align-middle">{{ $item->total_cantidad }}</td>
                                        <td class="text-end align-middle">S/ {{ number_format($item->total_subtotal, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No hay ventas en este periodo.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Reporte 3: inventario por categoría --}}
        <div class="col-12 col-lg-6">
            <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary h-100">
                <div class="card-header bg-white">
                    <h6 class="text-uppercase mb-0">Inventario actual por categoría</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover w-100 bg-white">
                            <thead>
                                <tr>
                                    <th class="text-start align-middle text-uppercase small">Categoría</th>
                                    <th class="text-center align-middle text-uppercase small">Productos</th>
                                    <th class="text-center align-middle text-uppercase small">Unidades</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categorias as $category)
                                    <tr>
                                        <td class="text-start align-middle">{{ $category->name }}</td>
                                        <td class="text-center align-middle">{{ $category->medicines_count }}</td>
                                        {{-- Sin medicamentos la suma llega como null --}}
                                        <td class="text-center align-middle">{{ $category->medicines_sum_stock ?? 0 }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">No hay categorías registradas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
