<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ITE | Gestión de Horarios Escolares</title>

  <link rel="preconnect" href="https://fonts.bunny.net" />
  <link href="https://fonts.bunny.net/css?family=space-grotesk:500,600,700&manrope:400,500,600,700" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="icon" type="image/x-icon" href="/images/logo.ico" />

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    :root{
      --ite-primary:#26BAA5;
      --ite-primary-85:rgba(38,186,165,.85);
      --ite-primary-soft:rgba(38,186,165,.08);
      --ite-primary-border:rgba(38,186,165,.35);

      --ite-secondary:#375F7A;
      --ite-secondary-85:rgba(55,95,122,.85);
      --ite-gradient:linear-gradient(135deg,#26BAA5 0%,#375F7A 100%);

      --bg:#F5F7F9;
      --card:#FFFFFF;
      --text:#0F172A;
      --muted:#6B7280;
      --line:#E5E7EB;
      --shadow:0 14px 40px rgba(15,23,42,.08);
      --radius:18px;
    }

    *{box-sizing:border-box}
    body{
      margin:0;
      font-family:Manrope,system-ui,-apple-system,Segoe UI,Roboto,Arial;
      color:var(--text);
      background:var(--bg);
      overflow-x:hidden;
    }
    a{color:inherit}

    .container{
      max-width:1120px;
      margin:0 auto;
      padding:0 1.25rem;
    }

    /* NAV */
    .nav{
      position:sticky; top:0; z-index:50;
      background:rgba(255,255,255,.82);
      backdrop-filter: blur(10px);
      border-bottom:1px solid var(--line);
    }
    .nav-inner{
      display:flex; align-items:center; justify-content:space-between;
      gap:1rem;
      padding:.9rem 0;
    }
    .brand{
      display:flex; align-items:center; gap:.75rem;
      text-decoration:none;
    }
    .brand img{width:40px;height:40px;object-fit:contain}
    .brand .t{
      font-family:"Space Grotesk",system-ui;
      font-weight:700;
      letter-spacing:-.01em;
      line-height:1.05;
      color:var(--ite-secondary);
    }
    .brand .s{font-size:.9rem;color:var(--muted)}

    .nav-actions{display:flex; align-items:center; gap:.6rem; flex-wrap:wrap}
    .btn{
      display:inline-flex; align-items:center; gap:.5rem;
      padding:.62rem .95rem;
      border-radius:999px;
      text-decoration:none;
      border:1px solid transparent;
      font-weight:700;
      transition:.18s ease;
      font-size:.95rem;
      white-space:nowrap;
    }
    .btn-primary{
      background:var(--ite-primary);
      color:#fff;
      box-shadow:0 12px 30px rgba(55,95,122,.16);
    }
    .btn-primary:hover{background:var(--ite-primary-85); transform:translateY(-1px)}
    .btn-ghost{
      background:#fff;
      border-color:var(--line);
      color:var(--ite-secondary);
    }
    .btn-ghost:hover{border-color:var(--ite-primary-border); transform:translateY(-1px)}
    .btn-wa{
      background:var(--ite-gradient);
      color:#fff;
    }
    .btn-wa:hover{filter:brightness(1.02); transform:translateY(-1px)}

    /* HERO */
    .hero{
      padding:3.25rem 0 2.25rem;
    }
    .hero-wrap{
      background:var(--card);
      border:1px solid var(--line);
      border-radius:calc(var(--radius) + 6px);
      box-shadow:var(--shadow);
      overflow:hidden;
    }
    .hero-grid{
      display:grid;
      grid-template-columns: 1.1fr .9fr;
      gap:0;
    }
    @media (max-width: 980px){
      .hero-grid{grid-template-columns:1fr}
    }

    .hero-left{padding:2.1rem}
    .kicker{
      display:inline-flex; align-items:center; gap:.5rem;
      padding:.4rem .7rem;
      border-radius:999px;
      background:var(--ite-primary-soft);
      border:1px solid var(--ite-primary-border);
      color:var(--ite-secondary);
      font-weight:800;
      font-size:.9rem;
    }
    .h1{
      font-family:"Space Grotesk",system-ui;
      font-weight:700;
      letter-spacing:-.02em;
      line-height:1.05;
      font-size:clamp(2rem, 3.6vw, 3rem);
      margin:.95rem 0 0;
      color:var(--ite-secondary);
    }
    .lead{
      margin:.9rem 0 0;
      color:var(--muted);
      line-height:1.7;
      max-width:62ch;
      font-size:1.02rem;
    }
    .hero-cta{margin-top:1.2rem; display:flex; gap:.7rem; flex-wrap:wrap}

    /* Right: IMAGE PLACEHOLDER */
    .hero-right{
      background:linear-gradient(180deg, rgba(38,186,165,.08), rgba(55,95,122,.06));
      border-left:1px solid var(--line);
      padding:1.25rem;
      display:flex;
      align-items:center;
      justify-content:center;
    }
    @media (max-width: 980px){
      .hero-right{border-left:none; border-top:1px solid var(--line)}
    }

    .img-slot{
      width:100%;
      max-width:460px;
      aspect-ratio: 4 / 3;
      border-radius:var(--radius);
      background:#fff;
      border:1px dashed rgba(55,95,122,.35);
      display:grid;
      place-items:center;
      text-align:center;
      padding:1.2rem;
    }
    .img-slot i{
      font-size:1.5rem;
      color:var(--ite-secondary);
      opacity:.9;
    }
    .img-slot b{
      display:block;
      margin-top:.6rem;
      font-family:"Space Grotesk";
      color:var(--ite-secondary);
      letter-spacing:-.01em;
    }
    .img-slot span{
      display:block;
      margin-top:.25rem;
      color:var(--muted);
      font-size:.95rem;
      line-height:1.5;
    }

    /* SECTIONS */
    .section{padding:2.25rem 0}
    .section h2{
      margin:0;
      font-family:"Space Grotesk";
      font-weight:700;
      letter-spacing:-.01em;
      color:var(--ite-secondary);
      font-size:1.6rem;
    }
    .section p{
      margin:.45rem 0 0;
      color:var(--muted);
      line-height:1.7;
      max-width:80ch;
    }

    .grid-3{
      margin-top:1.1rem;
      display:grid;
      grid-template-columns:repeat(3, minmax(0,1fr));
      gap:1rem;
    }
    @media (max-width: 980px){
      .grid-3{grid-template-columns:1fr}
    }
    .item{
      background:var(--card);
      border:1px solid var(--line);
      border-radius:var(--radius);
      padding:1.1rem 1.1rem;
    }
    .item-top{
      display:flex; align-items:center; gap:.7rem;
    }
    .icon{
      width:42px; height:42px;
      border-radius:14px;
      display:grid; place-items:center;
      background:var(--ite-primary-soft);
      border:1px solid var(--ite-primary-border);
      color:var(--ite-primary);
    }
    .item strong{
      display:block;
      color:var(--ite-secondary);
      font-weight:900;
    }
    .item small{
      display:block;
      margin-top:.25rem;
      color:var(--muted);
      line-height:1.6;
      font-size:.98rem;
    }

    /* Example schedule - minimal */
    .schedule{
      margin-top:1.1rem;
      background:var(--card);
      border:1px solid var(--line);
      border-radius:var(--radius);
      overflow:hidden;
    }
    .schedule-head{
      padding:1rem 1.1rem;
      border-bottom:1px solid var(--line);
      display:flex; align-items:center; justify-content:space-between; gap:1rem;
      flex-wrap:wrap;
    }
    .schedule-head b{
      font-family:"Space Grotesk";
      color:var(--ite-secondary);
    }
    .pill{
      border:1px solid var(--line);
      border-radius:999px;
      padding:.25rem .65rem;
      font-size:.85rem;
      color:var(--muted);
      background:#fff;
    }
    .days{
      display:grid;
      grid-template-columns:repeat(3, minmax(0,1fr));
    }
    @media (max-width: 980px){ .days{grid-template-columns:1fr} }
    .day{
      padding:1rem 1.1rem;
      border-right:1px solid var(--line);
      border-bottom:1px solid var(--line);
    }
    .days .day:nth-child(3n){border-right:none}
    @media (max-width: 980px){
      .day{border-right:none}
    }
    .day h4{
      margin:0 0 .65rem 0;
      font-family:"Space Grotesk";
      color:var(--ite-secondary);
      font-weight:700;
      display:flex; align-items:center; justify-content:space-between; gap:.7rem;
    }
    .row{
      display:flex; align-items:center; justify-content:space-between; gap:.8rem;
      padding:.55rem .65rem;
      border:1px solid var(--line);
      border-radius:14px;
      background:#fff;
      margin-top:.45rem;
      font-size:.95rem;
    }
    .row b{color:var(--ite-secondary)}
    .row span{color:var(--muted); font-size:.9rem}

    /* FOOTER */
    .footer{
      border-top:1px solid var(--line);
      padding:1.6rem 0 2rem;
      color:var(--muted);
      font-size:.95rem;
    }
    .footer-inner{
      display:flex; align-items:center; justify-content:space-between; gap:1rem;
      flex-wrap:wrap;
    }

    /* Floating WhatsApp (simple) */
    .float-wa{
      position:fixed;
      right:18px; bottom:18px;
      width:56px; height:56px;
      border-radius:999px;
      display:grid; place-items:center;
      background:var(--ite-primary);
      color:#fff;
      text-decoration:none;
      box-shadow:0 18px 55px rgba(15,23,42,.14);
      border:1px solid rgba(38,186,165,.35);
      transition:.18s ease;
      z-index:60;
    }
    .float-wa:hover{background:var(--ite-primary-85); transform:translateY(-2px)}

    /* ABOUT AUTHOR */
.about{
  padding:2.25rem 0;
}
.about-wrap{
  background:var(--card);
  border:1px solid var(--line);
  border-radius:var(--radius);
  box-shadow:var(--shadow);
  padding:1.35rem;
  display:grid;
  grid-template-columns: 1fr auto;
  gap:1rem;
  align-items:center;
}
@media (max-width: 980px){
  .about-wrap{grid-template-columns:1fr}
}

.about-left{
  display:flex;
  gap:1rem;
  align-items:flex-start;
}
.avatar{
  width:56px; height:56px;
  border-radius:16px;
  background:var(--ite-primary-soft);
  border:1px solid var(--ite-primary-border);
  display:grid;
  place-items:center;
  color:var(--ite-secondary);
  flex:0 0 auto;
}
.about-title{
  font-family:"Space Grotesk";
  font-weight:700;
  color:var(--ite-secondary);
  margin:0;
  line-height:1.15;
}
.about-text{
  margin:.35rem 0 0;
  color:var(--muted);
  line-height:1.7;
  max-width:70ch;
}

.about-right{
  display:flex;
  flex-direction:column;
  gap:.7rem;
  align-items:flex-end;
}
@media (max-width: 980px){
  .about-right{align-items:flex-start}
}

.social{
  display:flex;
  gap:.45rem;
  flex-wrap:wrap;
}
.social a{
  width:42px; height:42px;
  border-radius:999px;
  display:grid;
  place-items:center;
  text-decoration:none;
  background:#fff;
  border:1px solid var(--line);
  color:var(--ite-secondary);
  transition:.18s ease;
}
.social a:hover{
  border-color:var(--ite-primary-border);
  transform:translateY(-1px);
}

.support{
  display:flex;
  gap:.6rem;
  flex-wrap:wrap;
  align-items:center;
}
.support .hint{
  color:var(--muted);
  font-size:.95rem;
}
.btn-support{
  display:inline-flex; align-items:center; gap:.55rem;
  padding:.65rem .95rem;
  border-radius:999px;
  text-decoration:none;
  font-weight:800;
  border:1px solid transparent;
  color:#fff;
  background:var(--ite-gradient);
  transition:.18s ease;
  white-space:nowrap;
}
.btn-support:hover{filter:brightness(1.02); transform:translateY(-1px)}

.avatar{
  width:64px;
  height:64px;
  border-radius:18px;
  overflow:hidden;
  border:1px solid var(--line);
  box-shadow:0 8px 25px rgba(15,23,42,.08);
  flex:0 0 auto;
}
.avatar img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}

/* SECCIÓN APOYO ESCOLAR (notoria, corporativa) */
.support-section{
  padding: 2.4rem 0;
}
.support-wrap{
  background: var(--ite-gradient);
  border-radius: calc(var(--radius) + 8px);
  box-shadow: 0 18px 55px rgba(55,95,122,.18);
  overflow:hidden;
  position:relative;
}
.support-wrap::before{
  content:"";
  position:absolute;
  inset:-2px;
  background:
    radial-gradient(700px 320px at 15% 20%, rgba(255,255,255,.18), transparent 55%),
    radial-gradient(650px 320px at 85% 30%, rgba(255,255,255,.12), transparent 55%);
  pointer-events:none;
}
.support-inner{
  position:relative;
  padding: 1.6rem 1.6rem;
  display:grid;
  grid-template-columns: 1.1fr .9fr;
  gap: 1.2rem;
  align-items:center;
}
@media (max-width: 980px){
  .support-inner{grid-template-columns:1fr; padding:1.35rem}
}

.support-kicker{
  display:inline-flex;
  align-items:center;
  gap:.55rem;
  padding:.45rem .75rem;
  border-radius:999px;
  border:1px solid rgba(255,255,255,.28);
  background: rgba(255,255,255,.10);
  color: rgba(255,255,255,.92);
  font-weight:800;
  font-size:.92rem;
}
.support-title{
  margin:.75rem 0 0;
  font-family:"Space Grotesk", system-ui;
  font-weight:800;
  letter-spacing:-.02em;
  line-height:1.08;
  font-size: clamp(1.55rem, 2.6vw, 2.15rem);
  color:#fff;
}
.support-text{
  margin:.65rem 0 0;
  color: rgba(255,255,255,.92);
  opacity:.92;
  line-height:1.7;
  max-width:70ch;
}

.support-actions{
  display:flex;
  flex-direction:column;
  align-items:flex-end;
  gap:.7rem;
}
@media (max-width: 980px){
  .support-actions{align-items:flex-start}
}

.support-btn{
  display:inline-flex;
  align-items:center;
  gap:.6rem;
  padding:.8rem 1.05rem;
  border-radius:999px;
  text-decoration:none;
  font-weight:900;
  border:1px solid rgba(255,255,255,.22);
  background: rgba(255,255,255,.12);
  color:#fff;
  transition:.18s ease;
  white-space:nowrap;
}
.support-btn:hover{
  background: rgba(255,255,255,.18);
  transform: translateY(-1px);
}
.support-note{
  display:flex;
  gap:.55rem;
  align-items:center;
  color: rgba(255,255,255,.88);
  font-size:.95rem;
}
.support-note i{opacity:.95}


  </style>
</head>

<body>

  <!-- NAV -->
  <nav class="nav">
    <div class="container">
      <div class="nav-inner">
        <a href="/" class="brand">
          <img src="/images/logo.png" alt="Logo ITE" />
          <div>
            <div class="t">ITE Horarios</div>
            <div class="s">Horarios claros para familias y docentes</div>
          </div>
        </a>

        <div class="nav-actions">
          @auth
            <a class="btn btn-primary" href="{{ url('/dashboard') }}">
              <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
          @else
            <a class="btn btn-ghost" href="{{ route('login') }}">
              <i class="fa-solid fa-right-to-bracket"></i> Ingresar
            </a>
            @if (Route::has('register.show'))
              <a class="btn btn-primary" href="{{ route('register.show') }}">
                <i class="fa-solid fa-user-plus"></i> Crear cuenta
              </a>
            @endif
          @endauth

          <a class="btn btn-wa" href="https://wa.me/59171324941" target="_blank" rel="noopener">
            <i class="fa-brands fa-whatsapp"></i> WhatsApp
          </a>
        </div>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <header class="hero">
    <div class="container">
      <div class="hero-wrap">
        <div class="hero-grid">
          <div class="hero-left">
            <span class="kicker"><i class="fa-solid fa-mobile-screen"></i> 100% responsivo • PDF • Compartible</span>

            <h1 class="h1">
              Horarios escolares<br/>
              simples, visibles y siempre disponibles
            </h1>

            <p class="lead">
              Centraliza horarios por <b>hijo</b> o por <b>curso</b>. Evita el papel perdido y el mensaje de WhatsApp que se entierra.
              Diseño institucional, limpio y listo para imprimir o compartir.
            </p>

            <div class="hero-cta">
              <a class="btn btn-primary" href="#beneficios">
                <i class="fa-solid fa-sparkles"></i> Ver beneficios
              </a>
              
            </div>
          </div>

          <div class="hero-right">
            <!-- ESPACIO PARA IMAGEN HORARIO -->
            <!-- Reemplaza este bloque por un <img src="..."> cuando tengas la imagen -->
            <img 
                src="images/horario.png" 
                alt="Vista del horario ITE"
                style="
                    width:100%;
                    max-width:480px;
                    border-radius:20px;
                    border:1px solid var(--line);
                    box-shadow:0 18px 55px rgba(15,23,42,.12);
                    object-fit:contain;
                "
            />

            <!-- Ejemplo de imagen real:
            <img src="/images/horario-demo.png" alt="Horario" style="width:100%;max-width:460px;border-radius:18px;border:1px solid var(--line);box-shadow:var(--shadow);" />
            -->
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- BENEFICIOS -->
  <section class="section" id="beneficios">
    <div class="container">
      <h2>Beneficios</h2>
      <p>Menos confusión, más control. Una interfaz limpia que transmite tecnología educativa y confianza.</p>

      <div class="grid-3">
        <div class="item">
          <div class="item-top">
            <div class="icon"><i class="fa-solid fa-diagram-project"></i></div>
            <div>
              <strong>Todo en un solo lugar</strong>
              <small>Horarios, cursos y materias con acceso inmediato.</small>
            </div>
          </div>
        </div>

        <div class="item">
          <div class="item-top">
            <div class="icon"><i class="fa-solid fa-user-check"></i></div>
            <div>
              <strong>Vista por rol</strong>
              <small>Padres, docentes y alumnos ven lo que corresponde.</small>
            </div>
          </div>
        </div>

        <div class="item">
          <div class="item-top">
            <div class="icon"><i class="fa-solid fa-file-pdf"></i></div>
            <div>
              <strong>PDF listo para compartir</strong>
              <small>Imprime o envía sin depender de chats.</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECCIÓN APoyo ESCOLAR (APARTE, NOTORIA) -->
<section class="support-section" id="apoyo-escolar">
  <div class="container">
    <div class="support-wrap">
      <div class="support-inner">
        <div>
          <span class="support-kicker">
            <i class="fa-solid fa-graduation-cap"></i> Clases de apoyo escolar
          </span>

          <h2 class="support-title">
            Refuerzo personalizado para mejorar notas y confianza
          </h2>

          <p class="support-text">
            Si necesitas <b>apoyo escolar</b> (tareas, exámenes, refuerzo por tema), escríbeme directo por WhatsApp
            y coordinamos el nivel y horario.
          </p>
        </div>

        <div class="support-actions">
          <a class="support-btn" href="https://wa.me/59171324941" target="_blank" rel="noopener"
             aria-label="Clases de apoyo escolar por WhatsApp">
            <i class="fa-brands fa-whatsapp" style="font-size:1.15rem;"></i>
            Clic aquí para apoyo escolar
          </a>

          <div class="support-note">
            <i class="fa-solid fa-circle-check"></i>
            Respuesta rápida • +591 71324941
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

  <!-- ACERCA DEL AUTOR + REDES + APOYO ESCOLAR -->
<section class="about" id="autor">
  <div class="container">
    <div class="about-wrap">

      <div class="about-left">
        <!-- FOTO DEL AUTOR -->
        <div class="avatar">
          <img src="/images/david.png" alt="David Flores - Autor ITE">
        </div>

        <div>
          <h3 class="about-title">David Flores</h3>
          <p class="about-text">
            Desarrollador de soluciones web educativas y creador de <b>ITE Horarios</b>.
            Mi enfoque es crear herramientas claras, responsivas y funcionales para que
            padres, docentes y alumnos tengan el <b>horario disponible 24/7</b> sin depender del papel
            o mensajes que se pierden.
          </p>

          <!-- Redes del autor -->
          <div class="social" aria-label="Redes sociales de David Flores" style="margin-top:.7rem;">
            <a href="#" target="_blank" rel="noopener" aria-label="Facebook de David Flores">
              <i class="fa-brands fa-facebook"></i>
            </a>
            <a href="#" target="_blank" rel="noopener" aria-label="Instagram de David Flores">
              <i class="fa-brands fa-instagram"></i>
            </a>
            <a href="#" target="_blank" rel="noopener" aria-label="TikTok de David Flores">
              <i class="fa-brands fa-tiktok"></i>
            </a>
            <a href="#" target="_blank" rel="noopener" aria-label="YouTube de David Flores">
              <i class="fa-brands fa-youtube"></i>
            </a>
            <a href="#" target="_blank" rel="noopener" aria-label="LinkedIn de David Flores">
              <i class="fa-brands fa-linkedin"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- CLASES DE APOYO ESCOLAR -->
      <div class="about-right">
        <div class="support">
          <span class="hint">Para clases de apoyo escolar:</span>
          <a class="btn-support"
             href="https://wa.me/59171324941"
             target="_blank"
             rel="noopener"
             aria-label="Clases de apoyo escolar por WhatsApp">
            <i class="fa-brands fa-whatsapp"></i> Clic aquí
          </a>
        </div>

        <span class="pill" style="border-color:var(--ite-primary-border);">
          Atención directa con David Flores
        </span>
      </div>

    </div>
  </div>
</section>

  
  <!-- FOOTER -->
  <footer class="footer">
    <div class="container">
      <div class="footer-inner">
        <span>© {{ date('Y') }} ITE Horarios</span>
        <span>Santa Cruz, Bolivia</span>
      </div>
    </div>
  </footer>

  <a class="float-wa" href="https://wa.me/59171324941" target="_blank" rel="noopener" aria-label="WhatsApp ITE">
    <i class="fa-brands fa-whatsapp" style="font-size:1.35rem;"></i>
  </a>

</body>
</html>