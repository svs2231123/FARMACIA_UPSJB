@extends('template.administrador')
@section('title', 'PREFERENCIAS')
@section('name_section', 'PREFERENCIAS')
@section('description', 'Actualizar mis datos')
@section('item_section', 'Inicio')
@section('section', 'Preferencias')
@section('module', 'Cuenta')
@section('content')
    {{-- Mensaje flash: lo envía updatePreferences() --}}
    @if (session('ok'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('ok') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary">
        <div class="card-body">
            <p class="small text-muted">
                Rol: <span class="badge bg-primary-subtle text-primary">{{ $user->rol->nombre ?? 'Sin rol' }}</span>
            </p>
            {{-- PUT /profile/preferences → ProfileController@updatePreferences --}}
            <form action="{{ route('profile.preferences.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Nombre completo</label>
                    <input type="text" name="name" id="name" maxlength="255"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $user->name) }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="dni" class="form-label">DNI</label>
                    <input type="text" name="dni" id="dni" maxlength="8"
                        class="form-control @error('dni') is-invalid @enderror"
                        value="{{ old('dni', $user->dni) }}">
                    @error('dni')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Teléfono</label>
                    <input type="text" name="phone" id="phone" maxlength="15"
                        class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone', $user->phone) }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="tuition" class="form-label">Matrícula</label>
                    <input type="text" name="tuition" id="tuition" maxlength="20"
                        class="form-control @error('tuition') is-invalid @enderror"
                        value="{{ old('tuition', $user->tuition) }}">
                    @error('tuition')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" maxlength="255"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $user->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary text-white">Guardar</button>
                <a href="{{ route('profile.show') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
