@extends('ite.layout')

@section('title', 'ITE | Hijos')

@section('content')
    <section class="ite-shell">
        <div class="ite-section-header">
            <div>
                <h2 class="ite-section-title">Hijos registrados</h2>
                <p class="ite-section-subtitle">Gestiona hijos y horarios por dia.</p>
            </div>
            <a class="ite-button primary" href="{{ route('children.create') }}">Registrar hijo</a>
        </div>
        <div class="ite-grid columns-2">
            @forelse ($children as $child)
                <div class="ite-card">
                    <h3>{{ $child->name }}</h3>
                    <p>Curso: {{ $child->grade }} {{ $child->section }}</p>
                    <div class="ite-actions">
                        <a class="ite-button ghost" href="{{ route('children.edit', $child) }}">Editar</a>
                        <a class="ite-button primary" href="{{ route('children.schedule.edit', $child) }}">Horario</a>
                        <form method="POST" action="{{ route('children.destroy', $child) }}">
                            @csrf
                            @method('DELETE')
                            <button class="ite-button ghost" type="submit">Eliminar</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="ite-card">
                    <h3>Aun no hay hijos registrados.</h3>
                    <p>Usa el boton "Registrar hijo" para comenzar.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
