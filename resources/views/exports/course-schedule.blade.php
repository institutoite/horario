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
            table { width: 100%; border-collapse: collapse; margin-top: 12px; }
            th, td { border: 1px solid #d6e2e1; padding: 8px; text-align: center; }
            th { background: #e8f6f4; color: #375f7a; font-weight: bold; }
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
                    <div class="subtitle">Horario del curso</div>
                </div>
            </div>
            <div class="meta">
                <div>Curso: {{ $course->name }}</div>
                <div>Anio: {{ $course->academic_year }}</div>
                <div>Fecha: {{ date('d/m/Y') }}</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>PERIODO</th>
                    <th>LUNES</th>
                    <th>MARTES</th>
                    <th>MIERCOLES</th>
                    <th>JUEVES</th>
                    <th>VIERNES</th>
                    <th>SABADO</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="period">Primer periodo</td>
                    <td>{{ $schedule['lunes'][1]['subject'] }}</td>
                    <td>{{ $schedule['martes'][1]['subject'] }}</td>
                    <td>{{ $schedule['miercoles'][1]['subject'] }}</td>
                    <td>{{ $schedule['jueves'][1]['subject'] }}</td>
                    <td>{{ $schedule['viernes'][1]['subject'] }}</td>
                    <td>{{ $schedule['sabado'][1]['subject'] }}</td>
                </tr>
                <tr>
                    <td class="period">Recreo</td>
                    <td colspan="6">Recreo</td>
                </tr>
                <tr>
                    <td class="period">Segundo periodo</td>
                    <td>{{ $schedule['lunes'][2]['subject'] }}</td>
                    <td>{{ $schedule['martes'][2]['subject'] }}</td>
                    <td>{{ $schedule['miercoles'][2]['subject'] }}</td>
                    <td>{{ $schedule['jueves'][2]['subject'] }}</td>
                    <td>{{ $schedule['viernes'][2]['subject'] }}</td>
                    <td>{{ $schedule['sabado'][2]['subject'] }}</td>
                </tr>
                <tr>
                    <td class="period">Recreo</td>
                    <td colspan="6">Recreo</td>
                </tr>
                <tr>
                    <td class="period">Tercer periodo</td>
                    <td>{{ $schedule['lunes'][3]['subject'] }}</td>
                    <td>{{ $schedule['martes'][3]['subject'] }}</td>
                    <td>{{ $schedule['miercoles'][3]['subject'] }}</td>
                    <td>{{ $schedule['jueves'][3]['subject'] }}</td>
                    <td>{{ $schedule['viernes'][3]['subject'] }}</td>
                    <td>{{ $schedule['sabado'][3]['subject'] }}</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            ITE Educacion - Horario generado desde el facilitador escolar.
        </div>
    </body>
</html>
