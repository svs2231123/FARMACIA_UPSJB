@extends('template.administrador')
@section('title', 'CAMBIAR CONTRASEÑA')
@section('name_section', 'CAMBIAR CONTRASEÑA')
@section('description', 'Actualizar mi contraseña')
@section('item_section', 'Inicio')
@section('section', 'Cambiar contraseña')
@section('module', 'Cuenta')
@section('content')
    {{-- Mensaje flash: lo envía updatePassword() --}}
    @if (session('ok'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('ok') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary">
        <div class="card-body">
            {{-- PUT /profile/password → ProfileController@updatePassword --}}
            <form action="{{ route('profile.password.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="current_password" class="form-label">Contraseña actual</label>
                    <input type="password" name="current_password" id="current_password" autocomplete="current-password"
                        class="form-control @error('current_password') is-invalid @enderror">
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Nueva contraseña</label>
                    <input type="password" name="password" id="password" autocomplete="new-password"
                        class="form-control @error('password') is-invalid @enderror">
                    <div class="form-text">Mínimo 8 caracteres.</div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirmar nueva contraseña</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        autocomplete="new-password" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary text-white">Guardar</button>
                <a href="{{ route('profile.show') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
