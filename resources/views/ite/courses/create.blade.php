@extends('ite.layout')

@section('title', 'ITE | Crear Curso')

@section('content')
    <section class="ite-shell">
        <h2 class="ite-section-title">Crear curso</h2>
        <p class="ite-section-subtitle">Registra el curso y su anio academico.</p>
        <form class="ite-form" method="POST" action="{{ route('courses.store') }}">
            @csrf
            <label>
                Nombre del curso
                <input class="ite-input" type="text" name="name" value="{{ old('name') }}" placeholder="Ej: Ciencias 3ro" required>
            </label>
            <label>
                Anio academico
                <input class="ite-input" type="text" name="academic_year" value="{{ old('academic_year') }}" placeholder="Ej: 2026" required>
            </label>
            <div class="ite-actions">
                <a class="ite-button ghost" href="{{ route('courses.index') }}">Volver</a>
                <button class="ite-button primary" type="submit">Guardar</button>
            </div>
        </form>
    </section>
@endsection
