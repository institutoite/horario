@extends('ite.layout')

@section('title', 'ITE | Registrar Hijo')

@section('content')
    <section class="ite-shell">
        <h2 class="ite-section-title">Registrar hijo</h2>
        <p class="ite-section-subtitle">Completa los datos basicos del estudiante.</p>
        <form class="ite-form" method="POST" action="{{ route('children.store') }}">
            @csrf
            <label>
                Nombre completo
                <input class="ite-input" type="text" name="name" value="{{ old('name') }}" required>
            </label>
            <label>
                Curso o anio
                <input class="ite-input" type="text" name="grade" value="{{ old('grade') }}" placeholder="Ej: 6to" required>
            </label>
            <label>
                Paralelo (opcional)
                <input class="ite-input" type="text" name="section" value="{{ old('section') }}" placeholder="Ej: A">
            </label>
            <div class="ite-actions">
                <a class="ite-button ghost" href="{{ route('children.index') }}">Volver</a>
                <button class="ite-button primary" type="submit">Guardar</button>
            </div>
        </form>
    </section>
@endsection
