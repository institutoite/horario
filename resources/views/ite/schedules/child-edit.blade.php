@extends('ite.layout')

@section('title', 'ITE | Horario de Hijo')

@section('content')
    <section class="ite-shell">
        <h2 class="ite-section-title">Horario de {{ $child->name }}</h2>
        <p class="ite-section-subtitle">Tabla semanal limpia con tres periodos. Sabado es opcional.</p>
            <div class="ite-actions" style="margin-bottom: 12px; display: flex; gap: 0.7em; flex-wrap: wrap;">
                <a class="ite-button primary" href="{{ route('children.export.pdf', $child) }}" target="_blank" rel="noopener">Exportar PDF</a>
                <a class="ite-button primary" href="https://wa.me/?text={{ urlencode('Horario de '.$child->name.' ('.$child->grade.' '.$child->section.'). PDF: '.route('children.export.pdf', $child)) }}" target="_blank" rel="noopener">Enviar a WhatsApp</a>
                <button class="ite-button primary" onclick="openEditScheduleModal(event)"><i class="fa-solid fa-pen"></i> Editar horario</button>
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
                    ['label' => 'recreo'],
                    ['label' => 'Segundo periodo', 'slot' => 2],
                    ['label' => 'recreo'],
                    ['label' => 'Tercer periodo', 'slot' => 3],
                ];
                // Ocultar sábado si no hay materias
                $showSabado = false;
                foreach ([1,2,3] as $slot) {
                    if (!empty($schedule['sabado'][$slot]['subject'])) {
                        $showSabado = true;
                        break;
                    }
                }
                if (!$showSabado) {
                    unset($days['sabado']);
                }
            @endphp
            <div class="ite-table-wrapper">
                <div style="margin-bottom:1rem;text-align:right;">
                    <label style="font-size:1rem;cursor:pointer;">
                        <input type="checkbox" id="toggleSubjectColors" checked style="vertical-align:middle;margin-right:0.4em;">Ver materias con colores
                    </label>
                </div>
                <div class="ite-schedule-desktop">
                    <table class="ite-schedule-table">
                        <thead>
                            <tr>
                                @foreach ($days as $label)
                                    <th style="background:rgb(55,95,122);color:#fff;font-weight:bold;font-size:1.45em;text-transform:uppercase;box-shadow:0 2px 8px #0002;border-top-left-radius:10px;border-top-right-radius:10px;letter-spacing:0.08em;padding:1.2em 0.3em;">{{ $label }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                @if (isset($row['slot']))
                                    <tr>
                                        @foreach ($days as $day => $label)
                                            @php
                                                $subjectName = $schedule[$day][$row['slot']]['subject'] ?? '';
                                                $subjectObj = $subjects->firstWhere('name', $subjectName);
                                                $subjectColor = $subjectObj->color ?? '#e3eafc';
                                                $fontColor = $subjectObj->font_color ?? '#222';
                                            @endphp
                                            <td data-label="{{ $label }}" class="subject-cell" data-bg="{{ $subjectColor }}" data-font="{{ $fontColor }}" style="background:{{ $subjectName ? $subjectColor : '#f8fafc' }};color:{{ $subjectName ? $fontColor : '#222' }};text-align:center;">
                                                {{ $subjectName }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @elseif($row['label'] === 'recreo')
                                    <tr class="ite-recess-row">
                                        <td colspan="{{ count($days) }}" style="text-align:center;">
                                            <span class="ite-recess" style="letter-spacing:2em;">R E C R E O</span>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="ite-schedule-mobile" style="display:none;">
                    <div style="display:flex;justify-content:center;align-items:center;margin-bottom:1.2rem;gap:0.7rem;">
                        <button type="button" class="ite-button primary" style="font-size:1.2rem;padding:0.7em 1.2em;" onclick="prevScheduleDay()">&#8592;</button>
                        <span id="scheduleDayTitle" style="font-weight:bold;font-size:1.3rem;background:#f5f5f5;padding:0.5em 1.5em;border-radius:2em;box-shadow:0 2px 8px #0001;letter-spacing:0.1em;text-align:center;">Lunes</span>
                        <button type="button" class="ite-button primary" style="font-size:1.2rem;padding:0.7em 1.2em;" onclick="nextScheduleDay()">&#8594;</button>
                    </div>
                    <div style="background:#fff;border-radius:1.2em;box-shadow:0 2px 12px #0002;padding:1.2em 0.7em 0.7em 0.7em;max-width:420px;margin:auto;">
                        <table class="ite-schedule-table" style="width:100%;border-radius:1em;overflow:hidden;box-shadow:0 1px 6px #0001;">
                            <thead>
                                <tr style="background:rgb(55,95,122);">
                                    <th id="scheduleDayHeader" style="padding:0.7em 0.3em;color:#fff;"></th>
                                </tr>
                            </thead>
                            <tbody id="scheduleDayBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <script>
                const scheduleDays = @json(array_keys($days));
                const scheduleLabels = @json(array_values($days));
                const scheduleData = @json($schedule);
                const scheduleRows = @json($rows);
                let scheduleDayIndex = 0;
                function renderScheduleDay() {
                    const day = scheduleDays[scheduleDayIndex];
                    document.getElementById('scheduleDayTitle').innerText = scheduleLabels[scheduleDayIndex];
                    document.getElementById('scheduleDayHeader').innerText = scheduleLabels[scheduleDayIndex];
                    let html = '';
                    scheduleRows.forEach(function(row) {
                        if(row.slot) {
                            let subjectName = scheduleData[day][row.slot]?.subject || '';
                            let subjectColor = '#e3eafc';
                            let fontColor = '#222';
                            if(subjectName && window.subjectColors && window.subjectColors[subjectName]) {
                                subjectColor = window.subjectColors[subjectName].color;
                                fontColor = window.subjectColors[subjectName].font_color;
                            }
                            html += `<tr style='border-bottom:1px solid #e0e0e0;'>`+
                                `<td class='subject-cell' data-bg='${subjectColor}' data-font='${fontColor}' style='padding:0.7em 0.3em;text-align:center;background:${subjectName ? subjectColor : '#f8fafc'};color:${subjectName ? fontColor : '#222'};'>` + (subjectName || '<span style=\'color:#bbb\'>-</span>') + `</td>`+
                                `</tr>`;
                        } else if(row.label === 'recreo') {
                            html += `<tr class='ite-recess-row'><td style='text-align:center;background:#f8fafc;'><span class='ite-recess' style='letter-spacing:2em;color:#888;'>R E C R E O</span></td></tr>`;
                        }
                    });
                               
                                    // Mapeo de colores de materias para JS
                                    window.subjectColors = {};
                                    @foreach($subjects as $subject)
                                        window.subjectColors[@json($subject->name)] = {color: @json($subject->color ?? '#e3eafc'), font_color: @json($subject->font_color ?? '#222')};
                                    @endforeach

                                    // Switch para alternar colores
                                    function updateSubjectColorsDisplay() {
                                        const checked = document.getElementById('toggleSubjectColors').checked;
                                        // Desktop
                                        document.querySelectorAll('.ite-schedule-desktop .subject-cell').forEach(function(td) {
                                            if(checked) {
                                                td.style.background = td.getAttribute('data-bg');
                                                td.style.color = td.getAttribute('data-font');
                                            } else {
                                                td.style.background = '#fff';
                                                td.style.color = '#222';
                                            }
                                        });
                                        // Mobile
                                        document.querySelectorAll('.ite-schedule-mobile .subject-cell').forEach(function(td) {
                                            if(checked) {
                                                td.style.background = td.getAttribute('data-bg');
                                                td.style.color = td.getAttribute('data-font');
                                            } else {
                                                td.style.background = '#fff';
                                                td.style.color = '#222';
                                            }
                                        });
                                    }
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const toggle = document.getElementById('toggleSubjectColors');
                                        if(toggle) {
                                            toggle.addEventListener('change', updateSubjectColorsDisplay);
                                            updateSubjectColorsDisplay();
                                        }
                                    });
                                    // Llamar updateSubjectColorsDisplay después de renderizar día móvil
                                    function renderScheduleDay() {
                                        const day = scheduleDays[scheduleDayIndex];
                                        document.getElementById('scheduleDayTitle').innerText = scheduleLabels[scheduleDayIndex];
                                        document.getElementById('scheduleDayHeader').innerText = scheduleLabels[scheduleDayIndex];
                                        let html = '';
                                        scheduleRows.forEach(function(row) {
                                            if(row.slot) {
                                                let subjectName = scheduleData[day][row.slot]?.subject || '';
                                                let subjectColor = '#e3eafc';
                                                let fontColor = '#222';
                                                if(subjectName && window.subjectColors && window.subjectColors[subjectName]) {
                                                    subjectColor = window.subjectColors[subjectName].color;
                                                    fontColor = window.subjectColors[subjectName].font_color;
                                                }
                                                html += `<tr style='border-bottom:1px solid #e0e0e0;'>`+
                                                    `<td class='ite-period' style='padding:0.7em 0.3em;font-weight:500;color:#2a2a2a;'>${row.label}</td>`+
                                                    `<td class='subject-cell' data-bg='${subjectColor}' data-font='${fontColor}' style='padding:0.7em 0.3em;text-align:center;background:${subjectName ? subjectColor : '#f8fafc'};color:${subjectName ? fontColor : '#222'};'>` + (subjectName || '<span style=\'color:#bbb\'>-</span>') + `</td>`+
                                                    `</tr>`;
                                            } else if(row.label === 'recreo') {
                                                html += `<tr class='ite-recess-row'><td colspan='2' style='text-align:center;background:#f8fafc;'><span class='ite-recess' style='letter-spacing:2em;color:#888;'>R E C R E O</span></td></tr>`;
                                            }
                                        });
                                        document.getElementById('scheduleDayBody').innerHTML = html;
                                        updateSubjectColorsDisplay();
                                    }
                                
                    document.getElementById('scheduleDayBody').innerHTML = html;
                }
                function prevScheduleDay() {
                    if(scheduleDayIndex > 0) {
                        scheduleDayIndex--;
                        renderScheduleDay();
                    }
                }
                function nextScheduleDay() {
                    if(scheduleDayIndex < scheduleDays.length-1) {
                        scheduleDayIndex++;
                        renderScheduleDay();
                    }
                }
                function handleResponsiveSchedule() {
                    if(window.innerWidth < 700) {
                        document.querySelector('.ite-schedule-desktop').style.display = 'none';
                        document.querySelector('.ite-schedule-mobile').style.display = 'block';
                        renderScheduleDay();
                    } else {
                        document.querySelector('.ite-schedule-desktop').style.display = 'block';
                        document.querySelector('.ite-schedule-mobile').style.display = 'none';
                    }
                }
                window.addEventListener('resize', handleResponsiveSchedule);
                window.addEventListener('DOMContentLoaded', handleResponsiveSchedule);
            </script>
            <div class="ite-actions">
                <a class="ite-button primary" href="{{ url('/dashboard') }}">Volver</a>
            </div>

            <!-- Modal para editar horario -->
            <div id="editScheduleModal" style="display:none;position:fixed;z-index:1000;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.4);align-items:center;justify-content:center;">
                <div style="background:#fff;padding:2rem 1.5rem;border-radius:1rem;max-width:1200px;width:95vw;position:relative;">
                    <button onclick="closeEditScheduleModal()" style="position:absolute;top:1rem;right:1rem;background:none;border:none;font-size:1.3rem;cursor:pointer;"><i class='fa fa-times'></i></button>
                    <h3 style="margin-bottom:1rem;text-align:center;">Editar horario</h3>
                    <form method="POST" action="{{ route('children.schedule.update', $child) }}">
                        @csrf
                        @method('PUT')
                        <div class="ite-table-wrapper">
                            <table class="ite-schedule-table">
                                <thead>
                                    <tr>
                                        @foreach ($days as $label)
                                            <th>{{ $label }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rows as $row)
                                        @if (isset($row['slot']))
                                            <tr>
                                                @foreach ($days as $day => $label)
                                                    <td data-label="{{ $label }}">
                                                        <select name="schedule[{{ $day }}][{{ $row['slot'] }}][subject]" class="ite-input">
                                                            <option value="">Materia</option>
                                                            @foreach($subjects as $subject)
                                                                <option value="{{ $subject->name }}" @if(($schedule[$day][$row['slot']]['subject'] ?? '') == $subject->name) selected @endif>{{ $subject->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @elseif($row['label'] === 'recreo')
                                            <tr class="ite-recess-row">
                                                <td colspan="{{ count($days) }}" style="text-align:center;">
                                                    <span class="ite-recess" style="letter-spacing:2em;">R E C R E O</span>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="ite-actions">
                            <button class="ite-button primary" type="submit">Guardar horario</button>
                        </div>
                    </form>
                </div>
            </div>
            <script>
                function openEditScheduleModal(e) {
                    e.preventDefault();
                    document.getElementById('editScheduleModal').style.display = 'flex';
                }
                function closeEditScheduleModal() {
                    document.getElementById('editScheduleModal').style.display = 'none';
                }
            </script>
    </section>
@endsection
