@extends('ite.layout')

@section('title', 'ITE | Editar Curso')

@section('content')
    <section class="ite-shell">
        <h2 class="ite-section-title">Editar curso</h2>
        <p class="ite-section-subtitle">Actualiza la informacion del curso.</p>
        <form class="ite-form" method="POST" action="{{ route('courses.update', $course) }}">
            @csrf
            @method('PUT')
            <label>
                Nombre del curso
                <input class="ite-input" type="text" name="name" value="{{ old('name', $course->name) }}" required>
            </label>
            <label>
                Anio academico
                <input class="ite-input" type="text" name="academic_year" value="{{ old('academic_year', $course->academic_year) }}" required>
            </label>
            <div class="ite-actions">
                <a class="ite-button ghost" href="{{ route('courses.index') }}">Volver</a>
                <button class="ite-button primary" type="submit">Actualizar</button>
            </div>
        </form>
    </section>
@endsection
