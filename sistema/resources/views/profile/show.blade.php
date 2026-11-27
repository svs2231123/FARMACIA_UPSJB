@extends('template.administrador')
@section('title', 'MI PERFIL')
@section('name_section', 'MI PERFIL')
@section('description', 'Resumen de mi cuenta')
@section('item_section', 'Inicio')
@section('section', 'Mi Perfil')
@section('module', 'Cuenta')
@section('content')
    <div class="row g-3">
        {{-- Ficha del usuario (solo lectura) --}}
        <div class="col-12 col-lg-8">
            <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary h-100">
                <div class="card-body">
                    <div class="d-flex flex-column flex-sm-row align-items-center gap-3 mb-4">
                        <div class="rounded-circle bg-primary text-white fw-bold fs-1 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 96px; height: 96px;">
                            {{ mb_strtoupper(mb_substr($user->name, 0, 2)) }}
                        </div>
                        <div class="text-center text-sm-start">
                            <h2 class="h4 fw-bold mb-1">{{ $user->name }}</h2>
                            <span class="badge bg-primary-subtle text-primary rounded-pill">
                                {{ $user->rol->nombre ?? 'Sin rol' }}
                            </span>
                        </div>
                    </div>

                    <dl class="row mb-4">
                        <dt class="col-sm-4 text-uppercase small text-muted">DNI</dt>
                        <dd class="col-sm-8">{{ $user->dni }}</dd>
                        <dt class="col-sm-4 text-uppercase small text-muted">Matrícula / Colegiatura</dt>
                        <dd class="col-sm-8">{{ $user->tuition ?? '-' }}</dd>
                        <dt class="col-sm-4 text-uppercase small text-muted">Teléfono</dt>
                        <dd class="col-sm-8">{{ $user->phone ?? '-' }}</dd>
                        <dt class="col-sm-4 text-uppercase small text-muted">Correo</dt>
                        <dd class="col-sm-8 text-break">{{ $user->email }}</dd>
                        <dt class="col-sm-4 text-uppercase small text-muted">Fecha de registro</dt>
                        <dd class="col-sm-8 mb-0">{{ $user->created_at?->format('d/m/Y') ?? '-' }}</dd>
                    </dl>

                    <a href="{{ route('profile.preferences') }}" class="btn btn-primary text-white">
                        <i class="bi bi-sliders me-1"></i>Editar datos (Preferencias)
                    </a>
                    <a href="{{ route('profile.password') }}" class="btn btn-secondary">
                        <i class="bi bi-shield-lock me-1"></i>Cambiar contraseña
                    </a>
                </div>
            </div>
        </div>

        {{-- Actividad propia --}}
        <div class="col-12 col-lg-4">
            <div class="card bg-white border-0 shadow-sm mb-3">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-cart-check fs-1 text-primary"></i>
                    <div>
                        <div class="text-uppercase small text-muted">Ventas registradas por mí</div>
                        <div class="fs-4 fw-bold">{{ $cantidadVentas }}</div>
                    </div>
                </div>
            </div>
            <div class="card bg-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi bi-cash-coin fs-1 text-success"></i>
                    <div>
                        <div class="text-uppercase small text-muted">Total recaudado en mis ventas</div>
                        <div class="fs-4 fw-bold">S/ {{ number_format($totalRecaudado, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
