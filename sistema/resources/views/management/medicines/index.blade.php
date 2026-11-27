@extends('template.administrador')
@section('title', 'MEDICAMENTOS')
@section('name_section', 'MEDICAMENTOS')
@section('description', 'Listado de medicamentos')
@section('item_section', 'Inicio')
@section('section', 'Medicamentos')
@section('module', 'Gestión')
@section('content')
    {{-- Mensajes flash: los envían store(), update() y destroy() --}}
    @if (session('ok'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('ok') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary">
        <div class="card-header bg-white">
            <div class="row">
                <div class="col-12 col-md-3">
                    <a href="{{ route('medicines.create') }}"
                        class="btn btn-primary rounded-3 text-uppercase text-white w-100">
                        <i class="bi bi-plus-lg me-2"></i>
                        <span class="small fw-medium">Nuevo registro</span>
                    </a>
                </div>
            </div>
            {{-- Filtros: viajan por la URL (GET) → MedicineController@index --}}
            <form method="GET" action="{{ route('medicines.index') }}" class="row g-2 align-items-center mt-2">
                <div class="col-12 col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Buscar medicamento..."
                        aria-label="Buscar medicamento" value="{{ request('search') }}">
                </div>
                <div class="col-12 col-md-3">
                    <select name="category_id" class="form-select" aria-label="Categoría">
                        <option value="">Todas las categorías</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <select name="custom_filter" class="form-select" aria-label="Filtro personalizado">
                        <option value="">Filtro personalizado...</option>
                        <option value="sin_stock" {{ request('custom_filter') == 'sin_stock' ? 'selected' : '' }}>
                            Agotados
                        </option>
                        <option value="precio_asc" {{ request('custom_filter') == 'precio_asc' ? 'selected' : '' }}>
                            Menor precio primero
                        </option>
                        <option value="precio_desc" {{ request('custom_filter') == 'precio_desc' ? 'selected' : '' }}>
                            Mayor precio primero
                        </option>
                        <option value="stock_asc" {{ request('custom_filter') == 'stock_asc' ? 'selected' : '' }}>
                            Menor stock primero
                        </option>
                    </select>
                </div>
                <div class="col-auto">
                    <div class="form-check form-switch">
                        <input type="checkbox" name="low_stock" id="low_stock" value="1" class="form-check-input"
                            {{ request()->boolean('low_stock') ? 'checked' : '' }}>
                        <label for="low_stock" class="form-check-label small">Stock bajo (≤ 10)</label>
                    </div>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-dark" title="Buscar">
                        <i class="bi bi-search"></i>
                    </button>
                    @if (request()->anyFilled(['search', 'category_id', 'low_stock', 'custom_filter']))
                        <a href="{{ route('medicines.index') }}" class="btn btn-outline-danger" title="Limpiar filtros">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
        <div class="card-body">
            <h6 class="text-uppercase small text-muted mb-3">
                Total de registros encontrados: {{ $medicines->count() }}
            </h6>
            <table id="display" class="table table-sm table-hover w-100 bg-white">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-uppercase small">Nº</th>
                        <th class="text-center align-middle text-uppercase small">Imagen</th>
                        <th class="text-start align-middle text-uppercase small">Categoría</th>
                        <th class="text-start align-middle text-uppercase small">Nombre</th>
                        <th class="text-start align-middle text-uppercase small">Precio</th>
                        <th class="text-center align-middle text-uppercase small">Stock</th>
                        <th class="text-center align-middle text-uppercase small">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @php $contador = 1; @endphp
                    @foreach ($medicines as $medicine)
                        <tr>
                            <td class="text-center align-middle">{{ $contador }}</td>
                            <td class="text-center align-middle">
                                @if ($medicine->image)
                                    <img src="{{ asset('storage/' . $medicine->image) }}"
                                        alt="Imagen de {{ $medicine->name }}" class="rounded"
                                        style="width: 45px; height: 45px; object-fit: cover;">
                                @else
                                    <span class="badge bg-light text-muted fw-normal">Sin imagen</span>
                                @endif
                            </td>
                            <td class="text-start align-middle">{{ $medicine->category->name }}</td>
                            <td class="text-start align-middle">{{ $medicine->name }}</td>
                            <td class="text-start align-middle">S/ {{ number_format($medicine->price, 2) }}</td>
                            <td class="text-center align-middle">
                                @if ($medicine->stock == 0)
                                    <span class="badge bg-danger">{{ $medicine->stock }}</span>
                                @elseif ($medicine->stock <= 10)
                                    <span class="badge bg-warning text-dark">{{ $medicine->stock }}</span>
                                @else
                                    <span class="badge bg-success">{{ $medicine->stock }}</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <div class="dropdown">
                                    <button class="btn btn-light" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('medicines.edit', $medicine->id) }}">
                                                Editar
                                            </a>
                                        </li>
                                        <li>
                                            <form method="POST"
                                                action="{{ route('medicines.destroy', $medicine->id) }}"
                                                onsubmit="return confirm('¿Eliminar este registro?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item">Eliminar</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @php $contador++; @endphp
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
