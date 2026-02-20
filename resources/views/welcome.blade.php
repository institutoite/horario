<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>ITE | Facilitador de Horarios Escolares</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700&manrope:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
        <link rel="icon" type="image/x-icon" href="/images/logo.ico">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="ite-app ite-landing">
            <section class="ite-shell">
                <header class="ite-header">
                    <div class="ite-brand">
                        <img src="/images/logo.png" alt="Logo ITE">
                        <div>
                            <div class="ite-title">ITE Educacion</div>
                            <div class="ite-subtitle">Facilitador de Horarios Escolares</div>
                        </div>
                    </div>
                    <nav class="ite-nav">
                        @auth
                            <a class="ite-button ghost" href="{{ url('/dashboard') }}"><i class="fa-solid fa-gauge"></i>Dashboard</a>
                        @else
                            <a class="ite-button ghost" href="{{ route('login') }}"><i class="fa-solid fa-right-to-bracket"></i>Log in</a>
                            @if (Route::has('register.show'))
                                <a class="ite-button primary" href="{{ route('register.show') }}"><i class="fa-solid fa-user-plus"></i>Registrar</a>
                            @endif
                        @endauth
                        <a class="ite-button primary" href="https://wa.me/59171324941" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i>WhatsApp ITE</a>
                    </nav>
                </header>
            </section>

            <section class="ite-shell">
                <div class="ite-landing-hero">
                    <div>
                        <h1>Tu horario escolar, siempre a mano.</h1>
                        <p>
                            Una landing clara para organizarse, imprimir y compartir por WhatsApp con padres, profesores y estudiantes.
                            Todo en un solo lugar.
                        </p>
                        <div class="ite-pill-row">
                            <span class="ite-pill"><i class="fa-solid fa-print"></i>Imprimible al instante</span>
                            <span class="ite-pill"><i class="fa-brands fa-whatsapp"></i>Compartible por WhatsApp</span>
                            <span class="ite-pill"><i class="fa-solid fa-people-group"></i>Para familias y docentes</span>
                        </div>
                        <div class="ite-cta-row">
                            @auth
                                <a class="ite-button primary" href="{{ url('/dashboard') }}"><i class="fa-solid fa-gauge"></i>Ir al dashboard</a>
                            @else
                                <a class="ite-button primary" href="{{ route('login') }}"><i class="fa-solid fa-right-to-bracket"></i>Ingresar</a>
                                @if (Route::has('register.show'))
                                    <a class="ite-button ghost" href="{{ route('register.show') }}"><i class="fa-solid fa-user-plus"></i>Crear cuenta</a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </section>

            <section class="ite-grid columns-2">
                <div class="ite-card">
                    <h3><i class="fa-solid fa-people-roof"></i>Padres</h3>
                    <ul class="ite-list">
                        <li>Registrar hijos y cursos.</li>
                        <li>Crear horarios simples por dia.</li>
                        <li>Imprimir y compartir al instante.</li>
                    </ul>
                    <a class="ite-button ghost" href="{{ route('register.show') }}"><i class="fa-solid fa-user-plus"></i>Crear cuenta familiar</a>
                </div>
                <div class="ite-card">
                    <h3><i class="fa-solid fa-chalkboard-user"></i>Profesores</h3>
                    <ul class="ite-list">
                        <li>Gestionar cursos y periodos.</li>
                        <li>Ordenar por anio academico.</li>
                        <li>Compartir horarios con grupos.</li>
                    </ul>
                    <a class="ite-button ghost" href="{{ route('register.show') }}"><i class="fa-solid fa-layer-group"></i>Registrar curso</a>
                </div>
            </section>

            <section class="ite-shell" id="semanal">
                <h2 class="ite-section-title">Ejemplo de horario semanal</h2>
                <p class="ite-section-subtitle">Una vista generica y clara para organizar materias.</p>
                <div class="ite-day-grid">
                    <div class="ite-day-card">
                        <div class="ite-day-title">Lunes</div>
                        <div class="ite-day-list">
                            <span>Matematicas</span>
                            <span>Lenguaje</span>
                            <span>Ciencias</span>
                        </div>
                    </div>
                    <div class="ite-day-card">
                        <div class="ite-day-title">Martes</div>
                        <div class="ite-day-list">
                            <span>Biologia</span>
                            <span>Fisica</span>
                            <span>Ingles</span>
                        </div>
                    </div>
                    <div class="ite-day-card">
                        <div class="ite-day-title">Miercoles</div>
                        <div class="ite-day-list">
                            <span>Historia</span>
                            <span>Quimica</span>
                            <span>Geografia</span>
                        </div>
                    </div>
                    <div class="ite-day-card">
                        <div class="ite-day-title">Jueves</div>
                        <div class="ite-day-list">
                            <span>Artes</span>
                            <span>Matematicas</span>
                            <span>Computacion</span>
                        </div>
                    </div>
                    <div class="ite-day-card">
                        <div class="ite-day-title">Viernes</div>
                        <div class="ite-day-list">
                            <span>Educacion fisica</span>
                            <span>Literatura</span>
                            <span>Ciencias</span>
                        </div>
                    </div>
                    <div class="ite-day-card">
                        <div class="ite-day-title">Sabado (opcional)</div>
                        <div class="ite-day-list">
                            <span>Proyecto</span>
                            <span>Tutoria</span>
                            <span>Club</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="ite-ad">
                <strong>Tu hijo tiene dificultades en matematicas?</strong>
                <span>En ITE lo ayudamos paso a paso.</span>
                <a class="ite-button primary" href="https://wa.me/59171324941" target="_blank" rel="noopener">WhatsApp 59171324941</a>
            </section>

            <section class="ite-shell">
                <h2 class="ite-section-title">Siempre listo para imprimir y compartir</h2>
                <p class="ite-section-subtitle">Tus horarios se ven limpios, se imprimen facil y se envian por WhatsApp.</p>
                <div class="ite-grid columns-3">
                    <div class="ite-card">
                        <h3><i class="fa-solid fa-eye"></i>Vista clara</h3>
                        <p>Horarios simples, legibles y ordenados.</p>
                    </div>
                    <div class="ite-card">
                        <h3><i class="fa-solid fa-print"></i>Imprimible</h3>
                        <p>Ideal para pegar en casa o aula.</p>
                    </div>
                    <div class="ite-card">
                        <h3><i class="fa-brands fa-whatsapp"></i>Compartible</h3>
                        <p>Envialo por WhatsApp en segundos.</p>
                    </div>
                </div>
            </section>

            <section class="ite-shell">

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
    </body>
</html>
