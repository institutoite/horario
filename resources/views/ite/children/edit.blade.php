@extends('ite.layout')

@section('title', 'ITE | Editar Hijo')

@section('content')
    <section class="ite-shell">
        <h2 class="ite-section-title">Editar hijo</h2>
        <p class="ite-section-subtitle">Actualiza la informacion del estudiante.</p>
        <form class="ite-form" method="POST" action="{{ route('children.update', $child) }}">
            @csrf
            @method('PUT')
            <label>
                Nombre completo
                <input class="ite-input" type="text" name="name" value="{{ old('name', $child->name) }}" required>
            </label>
            <label>
                Curso o anio
                <input class="ite-input" type="text" name="grade" value="{{ old('grade', $child->grade) }}" required>
            </label>
            <label>
                Paralelo (opcional)
                <input class="ite-input" type="text" name="section" value="{{ old('section', $child->section) }}">
            </label>
            <div class="ite-actions">
                <a class="ite-button ghost" href="{{ route('children.index') }}">Volver</a>
                <button class="ite-button primary" type="submit">Actualizar</button>
            </div>
        </form>
    </section>
@endsection
