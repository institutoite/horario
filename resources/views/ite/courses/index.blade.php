@extends('ite.layout')

@section('title', 'ITE | Cursos')

@section('content')
    <section class="ite-shell">
        <div class="ite-section-header">
            <div>
                <h2 class="ite-section-title">Cursos registrados</h2>
                <p class="ite-section-subtitle">Gestiona cursos y horarios por dia.</p>
            </div>
            <a class="ite-button primary" href="{{ route('courses.create') }}">Crear curso</a>
        </div>
        <div class="ite-grid columns-2">
            @forelse ($courses as $course)
                <div class="ite-card">
                    <h3>{{ $course->name }}</h3>
                    <p>Anio academico: {{ $course->academic_year }}</p>
                    <div class="ite-actions">
                        <a class="ite-button ghost" href="{{ route('courses.edit', $course) }}">Editar</a>
                        <a class="ite-button primary" href="{{ route('courses.schedule.edit', $course) }}">Horario</a>
                        <form method="POST" action="{{ route('courses.destroy', $course) }}">
                            @csrf
                            @method('DELETE')
                            <button class="ite-button ghost" type="submit">Eliminar</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="ite-card">
                    <h3>Aun no hay cursos registrados.</h3>
                    <p>Usa el boton "Crear curso" para comenzar.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
