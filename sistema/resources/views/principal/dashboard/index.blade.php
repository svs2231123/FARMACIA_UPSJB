{{-- Vista hija: hereda la plantilla padre --}}
@extends('template.administrador')
{{-- Textos que la plantilla muestra en sus huecos --}}
@section('title', 'Dashboard') {{-- pestaña --}}
@section('name_section', 'Dashboard') {{-- encabezado --}}
@section('description', 'Resumen de estadísticas')
@section('item_section', 'Inicio') {{-- breadcrumb --}}
@section('section', 'Dashboard')
@section('module', 'Principal')
{{-- Contenido del dashboard: los datos llegan de DashboardController@index --}}
@section('content')
    {{-- Fila 1: tarjetas KPI --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card bg-white border-0 shadow-sm border-start border-4 border-success h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-cash-coin fs-1 text-success"></i>
                    <div>
                        <div class="text-uppercase small text-muted">Ventas del día</div>
                        <div class="fs-4 fw-bold">S/ {{ number_format($ventasDia, 2) }}</div>
                        <div class="small text-muted">{{ $cantidadVentasDia }} venta(s) hoy</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card bg-white border-0 shadow-sm border-start border-4 border-primary h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-calendar-check fs-1 text-primary"></i>
                    <div>
                        <div class="text-uppercase small text-muted">Ventas del mes</div>
                        <div class="fs-4 fw-bold">S/ {{ number_format($ventasMes, 2) }}</div>
                        <div class="small text-muted">{{ now()->format('m/Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card bg-white border-0 shadow-sm border-start border-4 border-secondary h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-people fs-1 text-secondary"></i>
                    <div>
                        <div class="text-uppercase small text-muted">Clientes registrados</div>
                        <div class="fs-4 fw-bold">{{ $clientesRegistrados }}</div>
                        <div class="small text-muted">En total</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card bg-white border-0 shadow-sm border-start border-4 border-warning h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-exclamation-triangle fs-1 text-warning"></i>
                    <div>
                        <div class="text-uppercase small text-muted">Medicamentos con stock bajo</div>
                        <div class="fs-4 fw-bold">{{ $medicamentosStockBajo }}</div>
                        <a href="{{ route('medicines.index', ['low_stock' => 1]) }}" class="small">Ver listado</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Fila 2: ventas de 7 días y ventas por categoría --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-8">
            <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary h-100">
                <div class="card-header bg-white">
                    <h6 class="text-uppercase mb-0">Ventas de los últimos 7 días (S/)</h6>
                </div>
                <div class="card-body">
                    <div class="position-relative" style="height: 280px;">
                        <canvas id="chartVentas7Dias"></canvas>
                    </div>
                    @if (array_sum($chart7DiasData) == 0)
                        <p class="small text-muted text-center mb-0 mt-2">No hubo ventas en estos 7 días.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary h-100">
                <div class="card-header bg-white">
                    <h6 class="text-uppercase mb-0">Ventas del mes por categoría</h6>
                </div>
                <div class="card-body">
                    <div class="position-relative" style="height: 280px;">
                        @if ($chartCategoriasData->isNotEmpty())
                            <canvas id="chartVentasCategoria"></canvas>
                        @else
                            <div class="h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                                <i class="bi bi-pie-chart fs-1"></i>
                                <span class="small">Aún no hay ventas este mes.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Fila 3: top 5 del mes y alertas de stock bajo --}}
    <div class="row g-3">
        <div class="col-12 col-lg-6">
            <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary h-100">
                <div class="card-header bg-white">
                    <h6 class="text-uppercase mb-0">Top 5 medicamentos del mes (unidades)</h6>
                </div>
                <div class="card-body">
                    <div class="position-relative" style="height: 280px;">
                        @if ($chartTopMedicamentosData->isNotEmpty())
                            <canvas id="chartTopMedicamentos"></canvas>
                        @else
                            <div class="h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                                <i class="bi bi-bar-chart fs-1"></i>
                                <span class="small">Aún no hay ventas este mes.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Alertas de stock bajo --}}
        <div class="col-12 col-lg-6">
            <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary h-100">
                <div class="card-header bg-white">
                    <h6 class="text-uppercase mb-0">Alertas de stock bajo</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse ($alertasStock as $medicine)
                            <li class="list-group-item d-flex align-items-center gap-2 px-0">
                                <div class="me-auto">
                                    <div class="fw-medium">{{ $medicine->name }}</div>
                                    <div class="small text-muted">{{ $medicine->category->name }}</div>
                                </div>
                                <span class="badge {{ $medicine->stock == 0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                    {{ $medicine->stock }}
                                </span>
                                <a href="{{ route('medicines.edit', $medicine->id) }}" class="btn btn-sm btn-light"
                                    title="Reabastecer">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted px-0">No hay medicamentos con stock bajo.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Últimas 5 ventas --}}
    <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary mt-4">
        <div class="card-header bg-white">
            <h6 class="text-uppercase mb-0">Últimas 5 ventas</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover w-100 bg-white">
                    <thead>
                        <tr>
                            <th class="text-start align-middle text-uppercase small">Fecha</th>
                            <th class="text-start align-middle text-uppercase small">Cliente</th>
                            <th class="text-end align-middle text-uppercase small">Total</th>
                            <th class="text-center align-middle text-uppercase small">Ver</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ultimasVentas as $sale)
                            <tr>
                                <td class="text-start align-middle">{{ $sale->date->format('d/m/Y H:i') }}</td>
                                <td class="text-start align-middle">{{ $sale->customer->name }}</td>
                                <td class="text-end align-middle">S/ {{ number_format($sale->total, 2) }}</td>
                                <td class="text-center align-middle">
                                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-sm btn-light"
                                        title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Aún no hay ventas registradas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Se usa chart.umd.min.js: es la versión de Chart.js que funciona con una etiqueta script normal --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.6.2/chart.umd.min.js"></script>
    <script>
        // Colores tomados de las variables de Bootstrap de la plantilla
        const color = (nombre) => getComputedStyle(document.documentElement).getPropertyValue('--bs-' + nombre).trim();
        const soles = (valor) => 'S/ ' + Number(valor).toFixed(2);
        const base = { responsive: true, maintainAspectRatio: false };

        // Gráfico 1: ventas de los últimos 7 días
        new Chart(document.getElementById('chartVentas7Dias'), {
            type: 'bar',
            data: {
                labels: @json($chart7DiasLabels),
                datasets: [{
                    label: 'Ventas',
                    data: @json($chart7DiasData),
                    backgroundColor: color('primary'),
                    borderRadius: 6
                }]
            },
            options: {
                ...base,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: (item) => soles(item.raw) } }
                },
                scales: { y: { beginAtZero: true, ticks: { callback: soles } } }
            }
        });

        // Gráfico 2: ventas del mes por categoría (el canvas solo existe si hay ventas)
        const canvasCategoria = document.getElementById('chartVentasCategoria');
        if (canvasCategoria) {
            new Chart(canvasCategoria, {
                type: 'doughnut',
                data: {
                    labels: @json($chartCategoriasLabels),
                    datasets: [{
                        data: @json($chartCategoriasData),
                        backgroundColor: ['primary', 'blue', 'teal', 'yellow', 'purple', 'orange', 'green', 'secondary'].map(color)
                    }]
                },
                options: {
                    ...base,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: { callbacks: { label: (item) => item.label + ': ' + soles(item.raw) } }
                    }
                }
            });
        }

        // Gráfico 3: top 5 medicamentos (barras horizontales)
        const canvasTop = document.getElementById('chartTopMedicamentos');
        if (canvasTop) {
            new Chart(canvasTop, {
                type: 'bar',
                data: {
                    labels: @json($chartTopMedicamentosLabels),
                    datasets: [{
                        label: 'Unidades',
                        data: @json($chartTopMedicamentosData),
                        backgroundColor: color('teal'),
                        borderRadius: 6
                    }]
                },
                options: {
                    ...base,
                    indexAxis: 'y',
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, ticks: { precision: 0 } },
                        // Los nombres largos se abrevian en el eje; al pasar el mouse se ven completos
                        y: {
                            ticks: {
                                callback(valor) {
                                    const nombre = this.getLabelForValue(valor);
                                    return nombre.length > 24 ? nombre.slice(0, 23) + '…' : nombre;
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
@endsection
