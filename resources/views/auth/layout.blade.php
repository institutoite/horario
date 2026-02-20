<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'ITE | Acceso')</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700&manrope:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
        <link rel="icon" type="image/x-icon" href="/images/logo.ico">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="ite-app ite-auth" style="min-height:100vh;display:flex;align-items:center;justify-content:center;">
            <section class="ite-shell ite-auth-card" style="width:100%;max-width:400px;">
                @yield('content')
            </section>
        </div>
    </body>
</html>
