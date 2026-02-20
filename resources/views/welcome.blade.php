<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ITE | Gestión de Horarios Escolares</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700&manrope:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="icon" type="image/x-icon" href="/images/logo.ico">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root{
            /* Brand */
            --ite-primary: #26BAA5;
            --ite-primary-85: rgba(38,186,165,0.85);
            --ite-primary-soft: rgba(38,186,165,0.08);
            --ite-primary-border: rgba(38,186,165,0.40);

            --ite-secondary: #375F7A;
            --ite-secondary-dark: #2F526A;
            --ite-secondary-85: rgba(55,95,122,0.85);
            --ite-secondary-text: rgba(55,95,122,0.90);

            --ite-gradient: linear-gradient(135deg, #26BAA5 0%, #375F7A 100%);

            /* Neutrals */
            --ite-white: #FFFFFF;
            --ite-black: #000000;
            --ite-bg: #F5F7F9;
            --ite-text: #0F172A;
            --ite-muted: #6B7280;
            --ite-divider: #E5E7EB;

            /* Elevation */
            --ite-shadow: 0 18px 50px rgba(15, 23, 42, 0.10);
            --ite-shadow-strong: 0 26px 70px rgba(15, 23, 42, 0.14);
        }

        *{ box-sizing: border-box; }
        html{ scroll-behavior: smooth; }
        body{
            margin:0;
            font-family: "Manrope", ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial;
            color: var(--ite-text);
            background: var(--ite-bg);
            overflow-x:hidden;
        }

        .ite-container{
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        /* Navbar */
        .ite-nav{
            position: sticky;
            top: 0;
            z-index: 50;
            background: var(--ite-secondary);
            border-bottom: 1px solid rgba(255,255,255,.12);
        }
        .ite-nav-inner{
            padding: .95rem 0;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .ite-brand{
            display:flex;
            align-items:center;
            gap:.75rem;
            text-decoration:none;
            color: var(--ite-white);
        }
        .ite-brand img{ width:44px; height:44px; object-fit:contain; }
        .ite-brand .t{
            font-family:"Space Grotesk", ui-sans-serif;
            font-weight: 800;
            letter-spacing: -0.01em;
            line-height: 1.05;
        }
        .ite-brand .s{
            color: rgba(255,255,255,.80);
            font-size:.92rem;
        }
        .ite-nav-links{
            display:flex; align-items:center; gap:.55rem; flex-wrap:wrap;
        }
        .ite-link{
            display:inline-flex; align-items:center; gap:.5rem;
            padding:.60rem .90rem;
            border-radius: 999px;
            text-decoration:none;
            color: rgba(255,255,255,.88);
            border: 1px solid rgba(255,255,255,.16);
            background: rgba(255,255,255,.06);
            transition: .2s ease;
        }
        .ite-link:hover{
            background: rgba(38,186,165,0.14);
            border-color: rgba(38,186,165,0.35);
            transform: translateY(-1px);
        }

        .ite-btn{
            display:inline-flex; align-items:center; gap:.55rem;
            padding:.70rem 1rem;
            border-radius: 999px;
            text-decoration:none;
            transition: .2s ease;
            border: 1px solid transparent;
            font-weight: 700;
        }
        .ite-btn-primary{
            background: var(--ite-primary);
            color: var(--ite-white);
            box-shadow: 0 14px 35px rgba(55,95,122,0.20);
        }
        .ite-btn-primary:hover{ background: var(--ite-primary-85); transform: translateY(-1px); }
        .ite-btn-ghost{
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.20);
            color: var(--ite-white);
        }
        .ite-btn-ghost:hover{
            background: rgba(255,255,255,.10);
            transform: translateY(-1px);
        }
        .ite-btn-premium{
            background: var(--ite-gradient);
            color: var(--ite-white);
            box-shadow: 0 18px 55px rgba(55,95,122,0.22);
        }
        .ite-btn-premium:hover{ filter: brightness(1.02); transform: translateY(-1px); }

        /* Hero */
        .ite-hero{
            position: relative;
            background: var(--ite-gradient);
            color: var(--ite-white);
            padding: 4.5rem 0 3rem;
            overflow:hidden;
        }
        .ite-hero::before{
            content:"";
            position:absolute;
            inset:-2px;
            background:
              radial-gradient(700px 350px at 15% 20%, rgba(255,255,255,.14), transparent 55%),
              radial-gradient(650px 350px at 85% 30%, rgba(255,255,255,.10), transparent 55%);
            pointer-events:none;
        }
        .ite-hero-grid{
            position: relative;
            display:grid;
            grid-template-columns: 1.05fr .95fr;
            gap: 1.5rem;
            align-items: center;
        }
        @media (max-width: 1024px){ .ite-hero-grid{ grid-template-columns: 1fr; } }

        .ite-chip-row{ display:flex; gap:.55rem; flex-wrap:wrap; }
        .ite-chip{
            display:inline-flex; align-items:center; gap:.5rem;
            padding:.45rem .75rem;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,.25);
            background: rgba(255,255,255,.10);
            color: rgba(255,255,255,.92);
            font-size: .92rem;
        }

        .ite-h1{
            font-family: "Space Grotesk", ui-sans-serif;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.05;
            font-size: clamp(2.2rem, 4vw, 3.35rem);
            margin: 1rem 0 0;
        }
        .ite-lead{
            margin-top: .95rem;
            color: rgba(255,255,255,.92);
            opacity: .92;
            font-size: 1.05rem;
            line-height: 1.65;
            max-width: 60ch;
        }
        .ite-cta-row{ display:flex; gap:.7rem; flex-wrap:wrap; margin-top: 1.25rem; }

        .ite-hero-card{
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 18px;
            box-shadow: 0 24px 70px rgba(0,0,0,.18);
            overflow:hidden;
        }
        .ite-hero-card-inner{ padding: 1.25rem; }
        .ite-pill{
            display:flex; align-items:center; justify-content:space-between;
            gap:.8rem;
            padding:.85rem 1rem;
            border-radius: 14px;
            background: rgba(255,255,255,.10);
            border: 1px solid rgba(255,255,255,.18);
            color: rgba(255,255,255,.94);
        }
        .ite-pill b{ font-family:"Space Grotesk"; letter-spacing:-.01em; }

        /* Sections */
        .ite-section{ padding: 3rem 0; }
        .ite-title{
            font-family:"Space Grotesk", ui-sans-serif;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: var(--ite-secondary);
            font-size: 1.85rem;
        }
        .ite-subtitle{
            margin-top: .45rem;
            color: var(--ite-muted);
            line-height: 1.7;
            max-width: 80ch;
        }
        .ite-sep{
            height: 1px;
            background: var(--ite-divider);
            margin: 1.25rem 0;
        }

        .ite-grid{ display:grid; gap: 1rem; }
        .ite-grid-3{ grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .ite-grid-2{ grid-template-columns: repeat(2, minmax(0, 1fr)); }
        @media (max-width: 1024px){
            .ite-grid-3{ grid-template-columns: 1fr; }
            .ite-grid-2{ grid-template-columns: 1fr; }
        }

        .ite-card{
            background: var(--ite-white);
            border: 1px solid var(--ite-divider);
            border-radius: 18px;
            box-shadow: var(--ite-shadow);
        }
        .ite-card:hover{ box-shadow: var(--ite-shadow-strong); transform: translateY(-2px); transition: .2s ease; }
        .ite-card-inner{ padding: 1.25rem; }

        .ite-kpi{
            display:flex; align-items:flex-start; gap:.9rem;
        }
        .ite-kpi i{
            width: 44px; height: 44px;
            display:grid; place-items:center;
            border-radius: 14px;
            background: var(--ite-primary-soft);
            border: 1px solid var(--ite-primary-border);
            color: var(--ite-primary);
        }
        .ite-kpi strong{
            display:block;
            font-weight: 900;
            color: var(--ite-secondary);
            font-size: 1.05rem;
        }
        .ite-kpi span{ color: var(--ite-muted); line-height:1.55; }

        /* Roles badges */
        .ite-badge{
            font-size:.80rem;
            color: var(--ite-secondary);
            border: 1px solid var(--ite-divider);
            background: #fff;
            padding: .18rem .60rem;
            border-radius: 999px;
        }

        /* Weekly schedule */
        .ite-week{
            display:grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: .75rem;
        }
        @media (max-width: 1024px){ .ite-week{ grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 640px){ .ite-week{ grid-template-columns: 1fr; } }

        .ite-day{
            background: var(--ite-white);
            border: 1px solid var(--ite-divider);
            border-radius: 18px;
            box-shadow: var(--ite-shadow);
            padding: 1rem;
        }
        .ite-day h4{
            margin:0;
            font-family:"Space Grotesk";
            font-weight: 800;
            color: var(--ite-secondary);
            display:flex; align-items:center; justify-content:space-between;
            gap:.6rem;
        }
        .ite-day .tag{
            font-size:.78rem;
            color: var(--ite-muted);
            border: 1px solid var(--ite-divider);
            padding:.15rem .55rem;
            border-radius: 999px;
        }
        .ite-subject{
            margin-top:.75rem;
            display:grid; gap:.45rem;
        }
        .ite-subject span{
            display:flex; justify-content:space-between; gap:.6rem;
            padding:.50rem .65rem;
            border-radius: 14px;
            border: 1px solid var(--ite-divider);
            background: #fff;
            color: #111827;
        }
        .ite-subject b{ color: var(--ite-secondary); font-weight: 800; }
        .ite-subject small{ color: var(--ite-muted); }

        /* Highlight section */
        .ite-highlight{
            background: var(--ite-white);
            border: 1px solid var(--ite-divider);
            border-radius: 18px;
            box-shadow: var(--ite-shadow);
            padding: 1.25rem;
            display:flex; align-items:center; justify-content:space-between; gap:1rem;
            flex-wrap: wrap;
        }
        .ite-highlight strong{
            font-family:"Space Grotesk";
            color: var(--ite-secondary);
            font-weight: 900;
            font-size: 1.12rem;
        }
        .ite-highlight span{
            display:block;
            color: var(--ite-muted);
            margin-top:.25rem;
            line-height:1.6;
        }

        /* Footer */
        .ite-footer{
            background: var(--ite-secondary);
            color: rgba(255,255,255,.88);
            padding: 2.4rem 0;
            border-top: 1px solid rgba(255,255,255,.12);
        }
        .ite-footer h3{
            font-family:"Space Grotesk";
            font-weight: 800;
            margin: 0 0 .55rem;
            color: var(--ite-white);
        }
        .ite-footer .muted{ color: rgba(255,255,255,.78); line-height:1.7; }
        .ite-footer a{
            color: rgba(255,255,255,.88);
            text-decoration:none;
        }
        .ite-footer a:hover{ color: var(--ite-primary); }

        .ite-footer-bottom{
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255,255,255,.12);
            display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;
            color: rgba(255,255,255,.75);
            font-size:.95rem;
        }

        /* Floating WA */
        .ite-float{
            position: fixed;
            right: 18px;
            bottom: 18px;
            display:flex;
            flex-direction: column;
            gap: .6rem;
            z-index: 60;
        }
        .ite-float a{
            width: 56px; height: 56px;
            border-radius: 999px;
            display:grid; place-items:center;
            text-decoration:none;
            border: 1px solid rgba(55,95,122,.25);
            background: #fff;
            box-shadow: 0 18px 55px rgba(15,23,42,.14);
            transition: .2s ease;
            color: var(--ite-secondary);
        }
        .ite-float a:hover{ transform: translateY(-2px); }
        .ite-float a.wa{
            background: var(--ite-primary);
            border-color: rgba(38,186,165,.35);
            color: white;
        }
        .ite-float a.wa:hover{ background: var(--ite-primary-85); }

        /* Scroll reveal animations */
        [data-reveal]{
            opacity: 0;
            transform: translateY(16px);
            filter: blur(6px);
            transition: opacity .7s ease, transform .7s ease, filter .7s ease;
        }
        [data-reveal].is-in{
            opacity: 1;
            transform: translateY(0);
            filter: blur(0);
        }
        [data-reveal="left"]{ transform: translateX(-16px); }
        [data-reveal="right"]{ transform: translateX(16px); }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="ite-nav">
        <div class="ite-container">
            <div class="ite-nav-inner">
                <a href="/" class="ite-brand">
                    <img src="/images/logo.png" alt="Logo ITE">
                    <div>
                        <div class="t">ITE Horarios</div>
                        <div class="s">Gestión escolar confiable y moderna</div>
                    </div>
                </a>

                <div class="ite-nav-links">
                    <a class="ite-link" href="#beneficios"><i class="fa-solid fa-sparkles"></i>Beneficios</a>
                    <a class="ite-link" href="#roles"><i class="fa-solid fa-users"></i>Usuarios</a>
                    <a class="ite-link" href="#ejemplo"><i class="fa-solid fa-calendar-days"></i>Ejemplo</a>

                    @auth
                        <a class="ite-btn ite-btn-primary" href="{{ url('/dashboard') }}">
                            <i class="fa-solid fa-gauge"></i>Dashboard
                        </a>
                    @else
                        <a class="ite-btn ite-btn-ghost" href="{{ route('login') }}">
                            <i class="fa-solid fa-right-to-bracket"></i>Ingresar
                        </a>
                        @if (Route::has('register.show'))
                            <a class="ite-btn ite-btn-primary" href="{{ route('register.show') }}">
                                <i class="fa-solid fa-user-plus"></i>Registrarse
                            </a>
                        @endif
                    @endauth

                    <a class="ite-btn ite-btn-premium" href="https://wa.me/59171324941" target="_blank" rel="noopener">
                        <i class="fa-brands fa-whatsapp"></i>WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <header class="ite-hero">
        <div class="ite-container">
            <div class="ite-hero-grid">
                <div data-reveal="left">
                    <div class="ite-chip-row">
                        <span class="ite-chip"><i class="fa-solid fa-shield"></i>Institucional y seguro</span>
                        <span class="ite-chip"><i class="fa-solid fa-mobile-screen"></i>Responsivo</span>
                        <span class="ite-chip"><i class="fa-solid fa-file-pdf"></i>Exportable</span>
                    </div>

                    <h1 class="ite-h1">
                        Gestión de horarios escolares <br>
                        <span style="text-decoration: underline; text-decoration-color: rgba(255,255,255,.55); text-underline-offset: 8px;">
                            clara, minimalista y moderna
                        </span>.
                    </h1>

                    <p class="ite-lead">
                        ITE permite a <b>administradores</b>, <b>profesores</b>, <b>padres</b> y <b>alumnos</b>
                        visualizar y gestionar <b>horarios</b>, <b>materias</b>, <b>cursos</b> y <b>actividades</b>
                        con una experiencia confiable y profesional.
                    </p>

                    <div class="ite-cta-row">
                        @auth
                            <a class="ite-btn ite-btn-primary" href="{{ url('/dashboard') }}">
                                <i class="fa-solid fa-gauge"></i>Ir al dashboard
                            </a>
                        @else
                            <a class="ite-btn ite-btn-primary" href="{{ route('login') }}">
                                <i class="fa-solid fa-right-to-bracket"></i>Iniciar sesión
                            </a>
                            @if (Route::has('register.show'))
                                <a class="ite-btn ite-btn-ghost" href="{{ route('register.show') }}">
                                    <i class="fa-solid fa-user-plus"></i>Crear cuenta
                                </a>
                            @endif
                        @endauth

                        <a class="ite-btn ite-btn-ghost" href="#ejemplo">
                            <i class="fa-solid fa-arrow-down"></i>Ver ejemplo
                        </a>
                    </div>
                </div>

                {{-- Right preview --}}
                <div data-reveal="right">
                    <div class="ite-hero-card">
                        <div class="ite-hero-card-inner">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem;">
                                <div>
                                    <div style="font-family:'Space Grotesk'; font-weight:900; font-size:1.15rem;">
                                        Panel inteligente
                                    </div>
                                    <div style="color: rgba(255,255,255,.88); opacity:.9; margin-top:.15rem;">
                                        Un vistazo rápido y ordenado
                                    </div>
                                </div>
                                <span class="ite-chip"><i class="fa-solid fa-bolt"></i>Dinámico</span>
                            </div>

                            <div style="height:1px; background: rgba(255,255,255,.18); margin: 1rem 0;"></div>

                            <div style="display:grid; gap:.55rem;">
                                <div class="ite-pill"><span><i class="fa-solid fa-user-gear"></i> Administrador</span> <b>Configura</b></div>
                                <div class="ite-pill"><span><i class="fa-solid fa-chalkboard-user"></i> Profesor</span> <b>Visualiza</b></div>
                                <div class="ite-pill"><span><i class="fa-solid fa-people-roof"></i> Padres</span> <b>Comparte</b></div>
                                <div class="ite-pill"><span><i class="fa-solid fa-graduation-cap"></i> Alumno</span> <b>Consulta</b></div>
                            </div>

                            <div style="margin-top: 1rem; display:flex; gap:.65rem; flex-wrap:wrap;">
                                <a class="ite-btn ite-btn-ghost" href="#roles"><i class="fa-solid fa-users"></i>Ver roles</a>
                                <a class="ite-btn ite-btn-primary" href="https://wa.me/59171324941" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-whatsapp"></i>Solicitar demo
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Si tienes una imagen real, descomenta y usa --}}
                    {{-- <img src="/images/hero-edu.png" alt="Educación" style="width:100%; margin-top: 1rem; border-radius:18px; border:1px solid rgba(255,255,255,.22); box-shadow: 0 24px 70px rgba(0,0,0,.18);" /> --}}
                </div>
            </div>
        </div>
    </header>

    {{-- BENEFICIOS --}}
    <section class="ite-section" id="beneficios">
        <div class="ite-container">
            <div data-reveal>
                <div class="ite-title">Beneficios claros para una escuela organizada</div>
                <div class="ite-subtitle">
                    Menos confusión. Más estructura. Una plataforma tecnológica educativa que transmite confianza.
                </div>
            </div>

            <div style="margin-top: 1.15rem;" class="ite-grid ite-grid-3">
                <div class="ite-card" data-reveal>
                    <div class="ite-card-inner">
                        <div class="ite-kpi">
                            <i class="fa-solid fa-diagram-project"></i>
                            <div>
                                <strong>Gestión completa</strong>
                                <span>Horarios, materias, cursos y actividades en un solo sistema.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ite-card" data-reveal>
                    <div class="ite-card-inner">
                        <div class="ite-kpi">
                            <i class="fa-solid fa-user-check"></i>
                            <div>
                                <strong>Vista por rol</strong>
                                <span>Admin, profesor, padre o alumno: cada uno ve lo que corresponde.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ite-card" data-reveal>
                    <div class="ite-card-inner">
                        <div class="ite-kpi">
                            <i class="fa-solid fa-file-arrow-down"></i>
                            <div>
                                <strong>Imprimir y compartir</strong>
                                <span>Exporta a PDF y compártelo sin perderlo en chats.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="margin-top: 1rem;" class="ite-highlight" data-reveal>
                <div>
                    <strong>El horario en papel se queda en casa. En WhatsApp se pierde. Con ITE, todos lo ven.</strong>
                    <span>Diseño limpio, institucional y moderno: exactamente tu identidad visual.</span>
                </div>
                <a class="ite-btn ite-btn-primary" href="https://wa.me/59171324941" target="_blank" rel="noopener">
                    <i class="fa-brands fa-whatsapp"></i>Contactar
                </a>
            </div>
        </div>
    </section>

    {{-- ROLES --}}
    <section class="ite-section" id="roles">
        <div class="ite-container">
            <div data-reveal>
                <div class="ite-title">Usuarios del sistema</div>
                <div class="ite-subtitle">
                    Administración institucional + experiencia simple para docentes y familias.
                </div>
            </div>

            <div style="margin-top: 1.15rem;" class="ite-grid ite-grid-2">
                <div class="ite-card" data-reveal="left">
                    <div class="ite-card-inner">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem;">
                            <div style="font-family:'Space Grotesk'; font-weight:900; color: var(--ite-secondary); font-size:1.15rem;">
                                <i class="fa-solid fa-user-gear" style="color: var(--ite-primary);"></i> Administradores
                            </div>
                            <span class="ite-badge">Estructura</span>
                        </div>
                        <div class="ite-subtitle" style="margin-top:.5rem;">
                            Configura cursos, materias, periodos y permisos con control total.
                        </div>
                        <div class="ite-sep"></div>
                        <ul style="margin:0; padding-left: 1.1rem; color: var(--ite-muted); line-height:1.7;">
                            <li>Gestionar cursos y paralelos.</li>
                            <li>Asignar materias y actividades.</li>
                            <li>Control de usuarios y acceso por rol.</li>
                        </ul>
                    </div>
                </div>

                <div class="ite-card" data-reveal="right">
                    <div class="ite-card-inner">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem;">
                            <div style="font-family:'Space Grotesk'; font-weight:900; color: var(--ite-secondary); font-size:1.15rem;">
                                <i class="fa-solid fa-chalkboard-user" style="color: var(--ite-primary);"></i> Profesores
                            </div>
                            <span class="ite-badge">Orden</span>
                        </div>
                        <div class="ite-subtitle" style="margin-top:.5rem;">
                            Visualiza horarios por curso y comparte rápidamente cuando lo necesites.
                        </div>
                        <div class="ite-sep"></div>
                        <ul style="margin:0; padding-left: 1.1rem; color: var(--ite-muted); line-height:1.7;">
                            <li>Ver horarios por curso/materia.</li>
                            <li>Acceso rápido desde el celular.</li>
                            <li>Exportar y compartir en PDF.</li>
                        </ul>
                    </div>
                </div>

                <div class="ite-card" data-reveal="left">
                    <div class="ite-card-inner">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem;">
                            <div style="font-family:'Space Grotesk'; font-weight:900; color: var(--ite-secondary); font-size:1.15rem;">
                                <i class="fa-solid fa-people-roof" style="color: var(--ite-primary);"></i> Padres
                            </div>
                            <span class="ite-badge">Confianza</span>
                        </div>
                        <div class="ite-subtitle" style="margin-top:.5rem;">
                            Ten el horario de tus hijos 24/7 sin depender de mensajes perdidos.
                        </div>
                        <div class="ite-sep"></div>
                        <ul style="margin:0; padding-left: 1.1rem; color: var(--ite-muted); line-height:1.7;">
                            <li>Horario por hijo y curso.</li>
                            <li>Compartir con familia en segundos.</li>
                            <li>Imprimir y pegar en casa.</li>
                        </ul>
                    </div>
                </div>

                <div class="ite-card" data-reveal="right">
                    <div class="ite-card-inner">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem;">
                            <div style="font-family:'Space Grotesk'; font-weight:900; color: var(--ite-secondary); font-size:1.15rem;">
                                <i class="fa-solid fa-graduation-cap" style="color: var(--ite-primary);"></i> Alumnos
                            </div>
                            <span class="ite-badge">Claridad</span>
                        </div>
                        <div class="ite-subtitle" style="margin-top:.5rem;">
                            Revisa tu horario y materias sin confusiones, desde cualquier dispositivo.
                        </div>
                        <div class="ite-sep"></div>
                        <ul style="margin:0; padding-left: 1.1rem; color: var(--ite-muted); line-height:1.7;">
                            <li>Vista semanal simple.</li>
                            <li>Acceso rápido a materias.</li>
                            <li>Menos “¿qué toca ahora?”.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div style="margin-top: 1rem; display:flex; gap:.7rem; flex-wrap:wrap;" data-reveal>
                @auth
                    <a class="ite-btn ite-btn-primary" href="{{ url('/dashboard') }}">
                        <i class="fa-solid fa-gauge"></i>Entrar al sistema
                    </a>
                @else
                    <a class="ite-btn ite-btn-primary" href="{{ route('login') }}">
                        <i class="fa-solid fa-right-to-bracket"></i>Iniciar sesión
                    </a>
                    @if (Route::has('register.show'))
                        <a class="ite-btn ite-btn-ghost" href="{{ route('register.show') }}">
                            <i class="fa-solid fa-user-plus"></i>Crear cuenta
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </section>

    {{-- EJEMPLO --}}
    <section class="ite-section" id="ejemplo">
        <div class="ite-container">
            <div data-reveal>
                <div class="ite-title">Ejemplo de horario semanal</div>
                <div class="ite-subtitle">Visual limpio, institucional y listo para compartir o imprimir.</div>
            </div>

            <div style="margin-top: 1.15rem;" class="ite-week">
                <div class="ite-day" data-reveal>
                    <h4>Lunes <span class="tag">3 clases</span></h4>
                    <div class="ite-subject">
                        <span><b>Matemáticas</b> <small>08:00</small></span>
                        <span><b>Lenguaje</b> <small>09:00</small></span>
                        <span><b>Ciencias</b> <small>10:00</small></span>
                    </div>
                </div>
                <div class="ite-day" data-reveal>
                    <h4>Martes <span class="tag">3 clases</span></h4>
                    <div class="ite-subject">
                        <span><b>Biología</b> <small>08:00</small></span>
                        <span><b>Física</b> <small>09:00</small></span>
                        <span><b>Inglés</b> <small>10:00</small></span>
                    </div>
                </div>
                <div class="ite-day" data-reveal>
                    <h4>Miércoles <span class="tag">3 clases</span></h4>
                    <div class="ite-subject">
                        <span><b>Historia</b> <small>08:00</small></span>
                        <span><b>Química</b> <small>09:00</small></span>
                        <span><b>Geografía</b> <small>10:00</small></span>
                    </div>
                </div>
                <div class="ite-day" data-reveal>
                    <h4>Jueves <span class="tag">3 clases</span></h4>
                    <div class="ite-subject">
                        <span><b>Artes</b> <small>08:00</small></span>
                        <span><b>Matemáticas</b> <small>09:00</small></span>
                        <span><b>Computación</b> <small>10:00</small></span>
                    </div>
                </div>
                <div class="ite-day" data-reveal>
                    <h4>Viernes <span class="tag">3 clases</span></h4>
                    <div class="ite-subject">
                        <span><b>Educación Física</b> <small>08:00</small></span>
                        <span><b>Literatura</b> <small>09:00</small></span>
                        <span><b>Ciencias</b> <small>10:00</small></span>
                    </div>
                </div>
                <div class="ite-day" data-reveal>
                    <h4>Sábado <span class="tag">opcional</span></h4>
                    <div class="ite-subject">
                        <span><b>Proyecto</b> <small>08:00</small></span>
                        <span><b>Tutoría</b> <small>09:00</small></span>
                        <span><b>Club</b> <small>10:00</small></span>
                    </div>
                </div>
            </div>

            <div style="margin-top: 1rem;" class="ite-highlight" data-reveal>
                <div>
                    <strong>¿Quieres que tu colegio se vea tecnológico y ordenado desde el primer día?</strong>
                    <span>ITE centraliza todo: horarios, materias, cursos y actividades con una experiencia moderna.</span>
                </div>
                <a class="ite-btn ite-btn-primary" href="https://wa.me/59171324941" target="_blank" rel="noopener">
                    <i class="fa-brands fa-whatsapp"></i>Escríbenos
                </a>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="ite-footer">
        <div class="ite-container">
            <div class="ite-grid ite-grid-3">
                <div data-reveal>
                    <h3>ITE Horarios</h3>
                    <div class="muted">
                        Plataforma tecnológica educativa para gestión institucional de horarios escolares.
                        Limpia, minimalista y confiable.
                    </div>
                </div>

                <div data-reveal>
                    <h3>Redes</h3>
                    <div class="muted" style="display:grid; gap:.35rem;">
                        <div><i class="fa-brands fa-facebook"></i> Facebook: ITE Bolivia</div>
                        <div><i class="fa-brands fa-instagram"></i> Instagram: @ite.educacion</div>
                        <div><i class="fa-brands fa-youtube"></i> YouTube: ITE Educación</div>
                        <div><i class="fa-brands fa-tiktok"></i> TikTok: @ite.apoyo</div>
                        <div><i class="fa-brands fa-linkedin"></i> LinkedIn: ITE Centro Educativo</div>
                    </div>
                </div>

                <div data-reveal>
                    <h3>Contacto</h3>
                    <div class="muted" style="display:grid; gap:.35rem;">
                        <div><i class="fa-solid fa-location-dot"></i> Santa Cruz, Bolivia</div>
                        <div><i class="fa-solid fa-envelope"></i> contacto@ite.edu</div>
                        <div><i class="fa-solid fa-phone"></i> +591 71324941</div>
                        <div style="margin-top:.6rem;">
                            <a class="ite-btn ite-btn-primary" href="https://wa.me/59171324941" target="_blank" rel="noopener">
                                <i class="fa-brands fa-whatsapp"></i>+591 71324941
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ite-footer-bottom">
                <span>© {{ date('Y') }} ITE Horarios. Todos los derechos reservados.</span>
            </div>
        </div>
    </footer>

    {{-- FLOATING --}}
    <div class="ite-float" aria-label="Accesos rápidos">
        <a class="wa" href="https://wa.me/59171324941" target="_blank" rel="noopener" aria-label="WhatsApp ITE">
            <i class="fa-brands fa-whatsapp" style="font-size: 1.35rem;"></i>
        </a>
        <a href="#beneficios" aria-label="Ir arriba / beneficios">
            <i class="fa-solid fa-arrow-up" style="font-size: 1.15rem;"></i>
        </a>
    </div>

    <script>
        // Animaciones al scroll (sin librerías)
        (function () {
            const els = document.querySelectorAll("[data-reveal]");
            const io = new IntersectionObserver((entries) => {
                entries.forEach((e) => {
                    if (e.isIntersecting) {
                        e.target.classList.add("is-in");
                        io.unobserve(e.target);
                    }
                });
            }, { threshold: 0.12 });

            els.forEach((el) => io.observe(el));
        })();
    </script>
</body>
</html>