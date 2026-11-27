@extends('template.administrador')
@section('title', 'NOTIFICACIONES')
@section('name_section', 'NOTIFICACIONES')
@section('description', 'Alertas de stock y ventas de hoy')
@section('item_section', 'Inicio')
@section('section', 'Notificaciones')
@section('module', 'Principal')
@section('content')
    <div class="row g-3">
        {{-- Medicamentos agotados o con stock bajo --}}
        <div class="col-12 col-lg-6">
            <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary h-100">
                <div class="card-header bg-white">
                    <h6 class="text-uppercase mb-0">Stock bajo ({{ $medicamentos->count() }})</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse ($medicamentos as $med)
                            <li class="list-group-item d-flex align-items-center gap-2 px-0">
                                <i class="bi bi-exclamation-triangle text-danger flex-shrink-0"></i>
                                <div class="me-auto">
                                    <div class="fw-medium">{{ $med->name }}</div>
                                    <div class="small text-muted">{{ $med->category->name }}</div>
                                </div>
                                <span class="badge {{ $med->stock == 0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                    {{ $med->stock == 0 ? 'Agotado' : $med->stock }}
                                </span>
                                <a href="{{ route('medicines.edit', $med->id) }}" class="btn btn-sm btn-primary text-white">
                                    Reabastecer
                                </a>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted px-0">No hay medicamentos con stock bajo.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        {{-- Ventas de hoy --}}
        <div class="col-12 col-lg-6">
            <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary h-100">
                <div class="card-header bg-white">
                    <h6 class="text-uppercase mb-0">Ventas de hoy ({{ $ventas->count() }})</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse ($ventas as $sale)
                            <li class="list-group-item d-flex align-items-center gap-2 px-0">
                                <i class="bi bi-check-circle text-success flex-shrink-0"></i>
                                <div class="me-auto">
                                    <div class="fw-medium">Venta #{{ $sale->id }} - {{ $sale->customer->name }}</div>
                                    <div class="small text-muted">
                                        {{ $sale->date->format('H:i') }} · Total: S/ {{ number_format($sale->total, 2) }}
                                    </div>
                                </div>
                                <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-sm btn-secondary">
                                    Ver detalle
                                </a>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted px-0">Hoy no se registraron ventas.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
