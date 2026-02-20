@extends('auth.layout')

@section('title', 'Iniciar sesión')

@section('content')
    <div style="text-align:center; margin-bottom: 1.5rem; font-size: 1.5rem; font-weight: bold;">LOGIN</div>
    <form class="ite-form" method="POST" action="{{ route('login.store') }}">
        @csrf
        <div style="position:relative;">
            <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#888;">
                <i class="fa-solid fa-phone"></i>
            </span>
            <input class="ite-input" style="padding-left:2.2rem;" type="tel" name="telefono" value="{{ old('telefono') }}" placeholder="Teléfono" required pattern="[0-9]{8,15}">
        </div>
        @error('telefono')
            <span class="ite-error">{{ $message }}</span>
        @enderror
        <div style="position:relative;">
            <input class="ite-input" id="password-input" type="password" name="password" placeholder="Contraseña" required style="padding-right:2.2rem;">
            <span style="position:absolute;right:10px;top:50%;transform:translateY(-50%);cursor:pointer;color:#888;" onclick="togglePassword()">
                <i id="eye-icon" class="fa-solid fa-eye"></i>
            </span>
        </div>
        <button class="ite-button primary" type="submit">Ingresar</button>
    </form>
    <script>
    function togglePassword() {
        const input = document.getElementById('password-input');
        const icon = document.getElementById('eye-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    </script>
    <div style="text-align:center; margin-top:1.5rem;">
        <span>¿No tienes cuenta?</span>
        <a class="ite-link" href="{{ route('register.show') }}" style="margin-left:0.5rem;">Regístrate aquí</a>
    </div>
@endsection
