@extends('auth.layout')

@section('title', 'Registro')

@section('content')
    <form class="ite-form" method="POST" action="{{ route('register.store') }}">
        @csrf
        <label>
            Nombre
            <input class="ite-input" type="text" name="name" value="{{ old('name') }}" required>
            @error('name')
                <span class="ite-error">{{ $message }}</span>
            @enderror
        </label>
        <label>
            Teléfono
            <div style="position:relative;">
                <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#888;">
                    <i class="fa-solid fa-phone"></i>
                </span>
                <input class="ite-input" style="padding-left:2.2rem;" type="tel" name="telefono" value="{{ old('telefono') }}" placeholder="Teléfono" required pattern="[0-9]{8,15}">
            </div>
            @error('telefono')
                <span class="ite-error">{{ $message }}</span>
            @enderror
        </label>
        <label>
            Rol
            <select class="ite-select" name="role" required>
                <option value="parent" @selected(old('role') === 'parent')>Padre o madre</option>
                <option value="teacher" @selected(old('role') === 'teacher')>Profesor o profesora</option>
            </select>
        </label>
        <label>
            Contraseña
            <input class="ite-input" type="password" name="password" required>
        </label>
        <label>
            Confirmar contraseña
            <input class="ite-input" type="password" name="password_confirmation" required>
        </label>
        <button class="ite-button primary" type="submit">Crear cuenta</button>
        <div style="text-align:center; margin-top:1.5rem;">
            <span>¿Ya tienes cuenta?</span>
            <a class="ite-link" href="{{ route('login') }}" style="margin-left:0.5rem;">Inicia sesión</a>
        </div>
    </form>
@endsection
