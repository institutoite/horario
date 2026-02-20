<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>ITE - Dashboard Horarios</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700&manrope:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
        <link rel="icon" type="image/x-icon" href="/images/logo.ico">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="ite-app">
                    @if (session('status'))
                        <div id="dashboard-status-message" style="display:none;">{{ session('status') }}</div>
                    @endif
                    <script>
                    // Recarga automática si hay mensaje de éxito tras agregar/eliminar hijo
                    document.addEventListener('DOMContentLoaded', function() {
                        var statusMsg = document.getElementById('dashboard-status-message');
                        if (statusMsg) {
                            // Pequeño retraso para mostrar el cambio visual si es necesario
                            setTimeout(function() {
                                window.location.reload();
                            }, 400);
                        }
                    });
                    </script>
            <section class="ite-shell">
                <header class="ite-header">
                    <div class="ite-brand">
                        <img src="/images/logo.png" alt="Logo ITE">
                        <div>
                            <div class="ite-title">Horarios Escolares</div>
                            <div class="ite-subtitle">Dashboard principal - vista rápida</div>
                        </div>
                    </div>
                    <nav class="ite-nav">
                        <a class="ite-button ghost" href="/"><i class="fa-solid fa-house"></i>Inicio</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="ite-button ghost" type="submit"><i class="fa-solid fa-right-from-bracket"></i>Salir</button>
                        </form>
                        <a class="ite-button primary" href="https://wa.me/59171324941" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i>WhatsApp ITE</a>
                    </nav>
                </header>
            </section>

          

            <section class="ite-shell">
                <div class="ite-section-header">
                    <div>
                        <h2 class="ite-section-title">Horarios por hijo</h2>
                        <p class="ite-section-subtitle">Tabla editable para cada hijo registrado.</p>
                    </div>
                    <div style="display:flex;gap:1rem;align-items:center;">
                        <a class="ite-button ghost" href="#" onclick="openAddChildModal(event)"><i class="fa-solid fa-user-plus"></i>Agregar hijo</a>
                            <!-- Modal Agregar Hijo -->
                            <div id="addChildModal" style="display:none;position:fixed;z-index:1000;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.4);align-items:center;justify-content:center;">
                                <div style="background:#fff;padding:2rem 1.5rem;border-radius:1rem;max-width:350px;width:90vw;position:relative;">
                                    <button onclick="closeAddChildModal()" style="position:absolute;top:1rem;right:1rem;background:none;border:none;font-size:1.3rem;cursor:pointer;"><i class='fa fa-times'></i></button>
                                    <h3 style="margin-bottom:1rem;text-align:center;">Agregar hijo</h3>
                                    <form method="POST" action="{{ route('children.store') }}">
                                        @csrf
                                        <div style="margin-bottom:1rem;">
                                            <input class="ite-input" type="text" name="name" placeholder="Nombre completo" required>
                                        </div>
                                        <div style="margin-bottom:1rem;">
                                            <input class="ite-input" type="text" name="grade" placeholder="Curso" required>
                                        </div>
                                        <div style="margin-bottom:1rem;">
                                            <input class="ite-input" type="text" name="section" placeholder="Paralelo (opcional)">
                                        </div>
                                        <button class="ite-button primary" type="submit" style="width:100%;">Agregar</button>
                                    </form>
                                </div>
                            </div>

                            <script>
                            function openAddChildModal(e) {
                                e.preventDefault();
                                document.getElementById('addChildModal').style.display = 'flex';
                            }
                            function closeAddChildModal() {
                                document.getElementById('addChildModal').style.display = 'none';
                            }
                            </script>
                    </div>
                </div>
                @if ($children->isEmpty())
                    <div class="ite-card">
                        <h3>Aun no hay hijos registrados.</h3>
                        <p>Usa el boton "Agregar hijo" para comenzar.</p>
                    </div>
                @else
                    <div class="ite-grid">
                        @foreach ($children as $child)
                            @php
                                $hasSchedule = isset($schedules[$child->id]) && collect($schedules[$child->id])->flatten()->filter(fn($v) => !empty($v['subject'] ?? ''))->isNotEmpty();
                            @endphp
                            <div class="ite-card">
                                <div class="ite-section-header">
                                    <div>
                                        <h3>{{ $child->name }}</h3>
                                        <p>Curso: {{ $child->grade }} {{ $child->section }}</p>
                                    </div>
                                    <div class="ite-actions" style="display:flex;gap:0.5rem;">
                                        <button class="ite-button ghost" onclick="openEditChildModal(event, {{ $child->id }}, '{{ addslashes($child->name) }}', '{{ addslashes($child->grade) }}', '{{ addslashes($child->section) }}')">
                                            <i class="fa-solid fa-pen"></i><span class="ite-action-label">Editar</span>
                                        </button>
                                        <form method="POST" action="{{ route('children.destroy', $child) }}" style="display:inline;" onsubmit="return showDeleteChildModal(event, '{{ $child->name }}', this)">
                                            @csrf
                                            @method('DELETE')
                                            <button class="ite-button ghost" type="submit">
                                                <i class="fa-solid fa-trash"></i><span class="ite-action-label">Eliminar</span>
                                            </button>
                                        </form>
                                        <a class="ite-button ghost" href="{{ route('children.schedule.edit', $child) }}">
                                            <i class="fa-solid fa-calendar"></i> Ver horario
                                        </a>
                                        <button class="ite-button primary" onclick="openScheduleModal(event, {{ $child->id }}, '{{ addslashes($child->name) }}', '{{ addslashes($child->grade) }}', '{{ addslashes($child->section) }}')">
                                            <i class="fa-solid fa-calendar-plus"></i> Agregar horario
                                        </button>
                                            <!-- Modal Agregar Horario -->
                                            <div id="scheduleModal" style="display:none;position:fixed;z-index:1000;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.4);align-items:center;justify-content:center;">
                                                <div id="scheduleModalContent" style="background:#fff;padding:2rem 1.5rem;border-radius:1rem;width:95vw;max-width:1200px;position:relative;">
                                                    <button onclick="closeScheduleModal()" style="position:absolute;top:1rem;right:1rem;background:none;border:none;font-size:1.3rem;cursor:pointer;"><i class='fa fa-times'></i></button>
                                                    <h3 style="margin-bottom:1rem;text-align:center;">Agregar horario</h3>
                                                    <form id="scheduleForm" method="POST" action="">
                                                        @method('PUT')
                                                        @csrf
                                                        <input type="hidden" name="child_id" id="scheduleChildId">
                                                        <div style="margin-bottom:1rem;text-align:center;">
                                                            <span id="scheduleChildInfo"></span>
                                                        </div>
                                                        <div id="scheduleTableWrapper">
                                                            <table class="ite-schedule-table">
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
                                                                        <td class="ite-period" data-label="PERIODO">Primer periodo</td>
                                                                        <td data-label="LUNES"><select name="schedule[lunes][1][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="MARTES"><select name="schedule[martes][1][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="MIERCOLES"><select name="schedule[miercoles][1][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="JUEVES"><select name="schedule[jueves][1][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="VIERNES"><select name="schedule[viernes][1][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="SABADO"><select name="schedule[sabado][1][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                    </tr>
                                                                    <tr class="ite-recess-row">
                                                                        <td class="ite-period" data-label="PERIODO">Recreo</td>
                                                                        <td data-label="LUNES"><span class="ite-recess">Recreo</span></td>
                                                                        <td data-label="MARTES"><span class="ite-recess">Recreo</span></td>
                                                                        <td data-label="MIERCOLES"><span class="ite-recess">Recreo</span></td>
                                                                        <td data-label="JUEVES"><span class="ite-recess">Recreo</span></td>
                                                                        <td data-label="VIERNES"><span class="ite-recess">Recreo</span></td>
                                                                        <td data-label="SABADO"><span class="ite-recess">Recreo</span></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="ite-period" data-label="PERIODO">Segundo periodo</td>
                                                                        <td data-label="LUNES"><select name="schedule[lunes][2][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="MARTES"><select name="schedule[martes][2][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="MIERCOLES"><select name="schedule[miercoles][2][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="JUEVES"><select name="schedule[jueves][2][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="VIERNES"><select name="schedule[viernes][2][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="SABADO"><select name="schedule[sabado][2][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                    </tr>
                                                                    <tr class="ite-recess-row">
                                                                        <td class="ite-period" data-label="PERIODO">Recreo</td>
                                                                        <td data-label="LUNES"><span class="ite-recess">Recreo</span></td>
                                                                        <td data-label="MARTES"><span class="ite-recess">Recreo</span></td>
                                                                        <td data-label="MIERCOLES"><span class="ite-recess">Recreo</span></td>
                                                                        <td data-label="JUEVES"><span class="ite-recess">Recreo</span></td>
                                                                        <td data-label="VIERNES"><span class="ite-recess">Recreo</span></td>
                                                                        <td data-label="SABADO"><span class="ite-recess">Recreo</span></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="ite-period" data-label="PERIODO">Tercer periodo</td>
                                                                        <td data-label="LUNES"><select name="schedule[lunes][3][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="MARTES"><select name="schedule[martes][3][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="MIERCOLES"><select name="schedule[miercoles][3][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="JUEVES"><select name="schedule[jueves][3][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="VIERNES"><select name="schedule[viernes][3][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                        <td data-label="SABADO"><select name="schedule[sabado][3][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div id="scheduleDayWrapper" style="display:none;">
                                                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                                                                <button type="button" class="ite-button ghost" onclick="prevScheduleDay()">&#8592; Día anterior</button>
                                                                <span id="scheduleDayTitle" style="font-weight:bold;font-size:1.2rem;"></span>
                                                                <button type="button" class="ite-button ghost" onclick="nextScheduleDay()">Día siguiente &#8594;</button>
                                                            </div>
                                                            <table class="ite-schedule-table">
                                                                <thead>
                                                                    <tr>
                                                                        <th>PERIODO</th>
                                                                        <th id="scheduleDayHeader"></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="ite-period">Primer periodo</td>
                                                                        <td><select name="schedule_day[1][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                    </tr>
                                                                    <tr class="ite-recess-row">
                                                                        <td class="ite-period">Recreo</td>
                                                                        <td><span class="ite-recess">Recreo</span></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="ite-period">Segundo periodo</td>
                                                                        <td><select name="schedule_day[2][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                    </tr>
                                                                    <tr class="ite-recess-row">
                                                                        <td class="ite-period">Recreo</td>
                                                                        <td><span class="ite-recess">Recreo</span></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="ite-period">Tercer periodo</td>
                                                                        <td><select name="schedule_day[3][subject]" class="ite-input"><option value="">Materia</option>@foreach($subjects as $subject)<option value="{{ $subject->name }}">{{ $subject->name }}</option>@endforeach</select></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                                <script>
                                                                // Responsive: mostrar tabla semanal en escritorio, día a día en móvil
                                                                function showScheduleModalResponsive() {
                                                                    const modalContent = document.getElementById('scheduleModalContent');
                                                                    const tableWrapper = document.getElementById('scheduleTableWrapper');
                                                                    const dayWrapper = document.getElementById('scheduleDayWrapper');
                                                                    if (window.innerWidth < 700) {
                                                                        modalContent.style.maxWidth = '95vw';
                                                                        modalContent.style.width = '95vw';
                                                                        tableWrapper.style.display = 'none';
                                                                        dayWrapper.style.display = 'block';
                                                                        scheduleDayIndex = 0;
                                                                        updateScheduleDay();
                                                                    } else {
                                                                        modalContent.style.maxWidth = '80vw';
                                                                        modalContent.style.width = '80vw';
                                                                        tableWrapper.style.display = 'block';
                                                                        dayWrapper.style.display = 'none';
                                                                    }
                                                                }
                                                                window.addEventListener('resize', showScheduleModalResponsive);
                                                                let scheduleDayIndex = 0;
                                                                const scheduleDays = ['lunes','martes','miercoles','jueves','viernes','sabado'];
                                                                function openScheduleModal(e, id, name, grade, section) {
                                                                    e.preventDefault();
                                                                    document.getElementById('scheduleModal').style.display = 'flex';
                                                                    document.getElementById('scheduleChildId').value = id;
                                                                    document.getElementById('scheduleChildInfo').innerText = name + ' - ' + grade + ' ' + section;
                                                                    document.getElementById('scheduleForm').action = '/children/' + id + '/schedule';
                                                                    showScheduleModalResponsive();
                                                                }
                                                                function closeScheduleModal() {
                                                                    document.getElementById('scheduleModal').style.display = 'none';
                                                                }
                                                                function prevScheduleDay() {
                                                                    if(scheduleDayIndex > 0) {
                                                                        scheduleDayIndex--;
                                                                        updateScheduleDay();
                                                                    }
                                                                }
                                                                function nextScheduleDay() {
                                                                    if(scheduleDayIndex < scheduleDays.length-1) {
                                                                        scheduleDayIndex++;
                                                                        updateScheduleDay();
                                                                    }
                                                                }
                                                                function updateScheduleDay() {
                                                                    const day = scheduleDays[scheduleDayIndex];
                                                                    document.getElementById('scheduleDayTitle').innerText = day.charAt(0).toUpperCase() + day.slice(1);
                                                                    document.getElementById('scheduleDayHeader').innerText = day.charAt(0).toUpperCase() + day.slice(1);
                                                                }
                                                                // Inicializar responsive al abrir modal
                                                                </script>
                                                        <button class="ite-button primary" type="submit" style="width:100%;margin-top:1rem;">Guardar horario</button>
                                                    </form>
                                                </div>
                                            </div>

                                            <script>
                                            function openScheduleModal(e, id, name, grade, section) {
                                                e.preventDefault();
                                                document.getElementById('scheduleModal').style.display = 'flex';
                                                document.getElementById('scheduleChildId').value = id;
                                                document.getElementById('scheduleChildInfo').innerText = name + ' - ' + grade + ' ' + section;
                                                document.getElementById('scheduleForm').action = '/children/' + id + '/schedule';
                                            }
                                            function closeScheduleModal() {
                                                document.getElementById('scheduleModal').style.display = 'none';
                                            }
                                            </script>
                                    </div>
                                        <!-- Modal Editar Hijo -->
                                        <div id="editChildModal" style="display:none;position:fixed;z-index:1000;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.4);align-items:center;justify-content:center;">
                                            <div style="background:#fff;padding:2rem 1.5rem;border-radius:1rem;max-width:350px;width:90vw;position:relative;">
                                                <button onclick="closeEditChildModal()" style="position:absolute;top:1rem;right:1rem;background:none;border:none;font-size:1.3rem;cursor:pointer;"><i class='fa fa-times'></i></button>
                                                <h3 style="margin-bottom:1rem;text-align:center;">Editar hijo</h3>
                                                <form id="editChildForm" method="POST" action="">
                                                    @csrf
                                                    @method('PUT')
                                                    <div style="margin-bottom:1rem;">
                                                        <input class="ite-input" id="editChildName" type="text" name="name" placeholder="Nombre completo" required>
                                                    </div>
                                                    <div style="margin-bottom:1rem;">
                                                        <input class="ite-input" id="editChildGrade" type="text" name="grade" placeholder="Curso" required>
                                                    </div>
                                                    <div style="margin-bottom:1rem;">
                                                        <input class="ite-input" id="editChildSection" type="text" name="section" placeholder="Paralelo (opcional)">
                                                    </div>
                                                    <button class="ite-button primary" type="submit" style="width:100%;">Guardar</button>
                                                </form>
                                            </div>
                                        </div>

                                        <script>
                                        function openEditChildModal(e, id, name, grade, section) {
                                            e.preventDefault();
                                            document.getElementById('editChildModal').style.display = 'flex';
                                            document.getElementById('editChildName').value = name;
                                            document.getElementById('editChildGrade').value = grade;
                                            document.getElementById('editChildSection').value = section;
                                            document.getElementById('editChildForm').action = '/children/' + id;
                                        }
                                        function closeEditChildModal() {
                                            document.getElementById('editChildModal').style.display = 'none';
                                        }
                                        </script>
                                </div>
                             
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

          

            <section class="ite-ad">
                <strong>Tu hijo tiene dificultades en matematicas?</strong>
                <span>En ITE lo ayudamos paso a paso.</span>
                <a class="ite-button primary" href="https://wa.me/59171324941" target="_blank" rel="noopener">WhatsApp 59171324941</a>
            </section>




           

         

            <section class="ite-footer">
                <div>
                    <h3>Redes sociales ITE</h3>
                    <div class="ite-socials">
                        <span>Facebook: ITE Bolivia</span>
                        <span>Instagram: @ite.educacion</span>
                        <span>YouTube: ITE Educacion</span>
                        <span>TikTok: @ite.apoyo</span>
                        <span>LinkedIn: ITE Centro Educativo</span>
                    </div>
                </div>
                <div>
                    <h3>Contacto institucional</h3>
                    <p>Direccion: Av. Educacion 123, Santa Cruz</p>
                    <p>Correo: contacto@ite.edu</p>
                    <p>Telefono: +591 71324941</p>
                    <div class="ite-ad">
                        <strong>Tu hijo tiene dificultades en matematicas?</strong>
                        <span>En ITE lo ayudamos paso a paso.</span>
                        <a class="ite-button primary" href="https://wa.me/59171324941" target="_blank" rel="noopener">WhatsApp 59171324941</a>
                    </div>
                </div>
            </section>
        </div>

        <div class="ite-floating">
            <a class="secondary" href="https://wa.me/59171324941" target="_blank" rel="noopener" aria-label="WhatsApp ITE">
                WA
            </a>
            <a href="https://wa.me/59171324941" target="_blank" rel="noopener" aria-label="Agendar por WhatsApp">
                +
            </a>
        </div>

        <!-- Modal de confirmación para eliminar hijo -->
        <div id="deleteChildModal" style="display:none;position:fixed;z-index:2000;top:0;left:0;width:100vw;height:100vh;background:rgba(38,186,165,0.13);align-items:center;justify-content:center;">
            <div style="background:#fff;padding:2.2rem 1.7rem;border-radius:1.2rem;max-width:350px;width:90vw;box-shadow:0 8px 32px #0002;position:relative;text-align:center;">
                <button onclick="closeDeleteChildModal()" style="position:absolute;top:1rem;right:1rem;background:none;border:none;font-size:1.3rem;cursor:pointer;color:#265f7a;"><i class='fa fa-times'></i></button>
                <div style="margin-bottom:1.2rem;font-size:1.7em;color:rgb(55,95,122);"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <h3 style="margin-bottom:0.7rem;font-size:1.15em;color:rgb(55,95,122);font-weight:700;">¿Eliminar hijo?</h3>
                <div id="deleteChildName" style="margin-bottom:1.2rem;color:#1e4666;font-weight:600;"></div>
                <div style="display:flex;gap:1em;justify-content:center;">
                    <button class="ite-button ghost" type="button" onclick="closeDeleteChildModal()">Cancelar</button>
                    <button class="ite-button primary" id="deleteChildConfirmBtn" style="background:linear-gradient(135deg,rgba(38,186,165,1),rgba(55,95,122,1));color:#fff;" type="button">Eliminar</button>
                </div>
            </div>
        </div>
        <script>
        let deleteChildForm = null;
        function showDeleteChildModal(e, name, form) {
            e.preventDefault();
            deleteChildForm = form;
            document.getElementById('deleteChildName').innerText = name;
            document.getElementById('deleteChildModal').style.display = 'flex';
            return false;
        }
        function closeDeleteChildModal() {
            document.getElementById('deleteChildModal').style.display = 'none';
            deleteChildForm = null;
        }
        document.addEventListener('DOMContentLoaded', function() {
            var confirmBtn = document.getElementById('deleteChildConfirmBtn');
            if(confirmBtn) {
                confirmBtn.onclick = function() {
                    if(deleteChildForm) deleteChildForm.submit();
                    closeDeleteChildModal();
                };
            }
        });
        </script>
    </body>
</html>
