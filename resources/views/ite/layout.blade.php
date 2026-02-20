<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'ITE | Horarios')</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700&manrope:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
        <link rel="icon" type="image/x-icon" href="/images/logo.ico">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="ite-app">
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
                        <a class="ite-button ghost" href="/"><i class="fa-solid fa-house"></i>Inicio</a>
                        <a class="ite-button ghost" href="/dashboard"><i class="fa-solid fa-gauge"></i>Dashboard</a>
                        {{-- <a class="ite-button ghost" href="{{ route('children.index') }}"><i class="fa-solid fa-children"></i>Hijos</a> --}}
                        {{-- <a class="ite-button ghost" href="{{ route('courses.index') }}"><i class="fa-solid fa-layer-group"></i>Cursos</a> --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="ite-button ghost" type="submit"><i class="fa-solid fa-right-from-bracket"></i>Salir</button>
                        </form>
                        <a class="ite-button primary" href="https://wa.me/59171324941" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i>WhatsApp ITE</a>
                    </nav>
                </header>
            </section>

            @if (session('status'))
                <section class="ite-ad">
                    <strong>{{ session('status') }}</strong>
                    <span>Actualizacion registrada correctamente.</span>
                </section>
            @endif

            @yield('content')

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
