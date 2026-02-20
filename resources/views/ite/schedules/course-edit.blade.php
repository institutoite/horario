@extends('ite.layout')

@section('title', 'ITE | Horario de Curso')

@section('content')
    <section class="ite-shell">
        <h2 class="ite-section-title">Horario de {{ $course->name }}</h2>
        <p class="ite-section-subtitle">Tabla semanal limpia con tres periodos. Sabado es opcional.</p>
        <form method="POST" action="{{ route('courses.schedule.update', $course) }}">
            @csrf
            @method('PUT')
            <div class="ite-actions" style="margin-bottom: 12px;">
                <a class="ite-button ghost" href="{{ route('courses.export.pdf', $course) }}" target="_blank" rel="noopener">Exportar PDF</a>
                <a class="ite-button ghost" href="https://wa.me/?text={{ urlencode('Horario del curso '.$course->name.' ('.$course->academic_year.'). PDF: '.route('courses.export.pdf', $course)) }}" target="_blank" rel="noopener">Enviar a WhatsApp</a>
            </div>
            @php
                $days = [
                    'lunes' => 'LUNES',
                    'martes' => 'MARTES',
                    'miercoles' => 'MIERCOLES',
                    'jueves' => 'JUEVES',
                    'viernes' => 'VIERNES',
                    'sabado' => 'SABADO',
                ];
                $rows = [
                    ['label' => 'Primer periodo', 'slot' => 1],
                    ['label' => 'Recreo', 'slot' => null],
                    ['label' => 'Segundo periodo', 'slot' => 2],
                    ['label' => 'Recreo', 'slot' => null],
                    ['label' => 'Tercer periodo', 'slot' => 3],
                ];
            @endphp
            <div class="ite-table-wrapper">
                <table class="ite-schedule-table">
                    <thead>
                        <tr>
                            <th>PERIODO</th>
                            @foreach ($days as $label)
                                <th>{{ $label }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr @class(['ite-recess-row' => $row['slot'] === null])>
                                <td class="ite-period" data-label="PERIODO">{{ $row['label'] }}</td>
                                @foreach ($days as $day => $label)
                                    <td data-label="{{ $label }}">
                                        @if ($row['slot'])
                                            <input
                                                class="ite-input ite-table-input"
                                                type="text"
                                                name="schedule[{{ $day }}][{{ $row['slot'] }}][subject]"
                                                value="{{ $schedule[$day][$row['slot']]['subject'] }}"
                                                placeholder="Materia"
                                            >
                                        @else
                                            <span class="ite-recess">Recreo</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="ite-actions">
                <a class="ite-button ghost" href="{{ route('courses.index') }}">Volver</a>
                <button class="ite-button primary" type="submit">Guardar horario</button>
            </div>
        </form>
    </section>
@endsection
