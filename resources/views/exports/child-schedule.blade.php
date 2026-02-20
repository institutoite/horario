<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <link rel="icon" type="image/x-icon" href="/images/logo.ico">
        <style>
            * { box-sizing: border-box; }
            body { font-family: DejaVu Sans, Arial, sans-serif; color: #0f1f26; font-size: 12px; }
            .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
            .brand { display: flex; gap: 12px; align-items: center; }
            .brand img { width: 48px; height: auto; display: block; }
            .title { font-size: 16px; font-weight: bold; }
            .subtitle { font-size: 12px; color: #5c6a73; }
            .meta { font-size: 12px; color: #375f7a; }
            table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 12px; }
                        /* Esquinas redondeadas */
                        th:first-child { border-top-left-radius: 5px; }
                        th:last-child { border-top-right-radius: 5px; }
                        tbody tr:last-child td:first-child { border-bottom-left-radius: 5px; }
                        tbody tr:last-child td:last-child { border-bottom-right-radius: 5px; }
            th, td { border: 1px solid #d6e2e1; padding: 8px; text-align: center; }
            th { background: rgb(55,95,122); color: #fff; font-weight: bold; text-transform: uppercase; font-size: 18px; letter-spacing: 0.08em; padding: 16px 0 16px 0; border-top-left-radius: 10px; border-top-right-radius: 10px; box-shadow: 0 2px 8px #0002; }
            .period { text-align: left; font-weight: bold; background: #f3f7f8; }
            .footer { margin-top: 16px; font-size: 11px; color: #5c6a73; }
        </style>
    </head>
    <body>
        @if (!empty($exportMode) && $exportMode === 'html')
            <p style="font-size: 12px; color: #5c6a73; margin-bottom: 8px;">
                Exportacion en modo HTML. Instala DomPDF para descargar PDF.
            </p>
        @endif
        <div class="header">
            <div class="brand">
                <img src="{{ public_path('images/logo.png') }}" alt="ITE">
                <div>
                    <div class="title">ITE | Facilitador de Horarios</div>
                    <div class="subtitle">Horario del estudiante</div>
                </div>
            </div>
            <div class="meta">
                <div>Estudiante: {{ $child->name }}</div>
                <div>Curso: {{ $child->grade }} {{ $child->section }}</div>
                <div>Fecha: {{ date('d/m/Y') }}</div>
            </div>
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
            // Verificar si sábado tiene alguna materia asignada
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
            $rows = [
                ['slot' => 1],
                ['label' => 'recreo'],
                ['slot' => 2],
                ['label' => 'recreo'],
                ['slot' => 3],
            ];
            $subjectColors = [];
            if (isset($subjects)) {
                foreach ($subjects as $subject) {
                    $subjectColors[$subject->name] = [
                        'color' => $subject->color ?? '#e3eafc',
                        'font_color' => $subject->font_color ?? '#222',
                    ];
                }
            }
        @endphp
        <table>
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
                                @php
                                    $subjectName = $schedule[$day][$row['slot']]['subject'] ?? '';
                                    $color = $subjectColors[$subjectName]['color'] ?? '#e3eafc';
                                    $font = $subjectColors[$subjectName]['font_color'] ?? '#222';
                                @endphp
                                <td style="background:{{ $subjectName ? $color : '#f8fafc' }};color:{{ $subjectName ? $font : '#222' }};text-align:center;">
                                    {{ $subjectName }}
                                </td>
                            @endforeach
                        </tr>
                    @elseif(isset($row['label']) && $row['label'] === 'recreo')
                        <tr class="ite-recess-row">
                            <td colspan="{{ count($days) }}" style="text-align:center;background:#f8fafc;">
                                <span class="ite-recess" style="letter-spacing:2em;color:#888;">R E C R E O</span>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            ITE Educacion - Horario generado desde el facilitador escolar.
        </div>
    </body>
</html>
