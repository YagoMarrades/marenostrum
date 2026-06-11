<?php
// ============================================================
//  views/menuview.php — Vista principal
//  TravelWeb/views/menuview.php
// ============================================================
/* @var MenuController $ctrl */

// Helper: convierte ruta relativa BD en URL absoluta web
function imgUrl(string $ruta): string {
    // Detecta automáticamente el subdirectorio del proyecto
    // __DIR__ = TravelWeb/views, necesitamos TravelWeb/
    $docRoot   = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    $proyDir   = str_replace('\\', '/', dirname(__DIR__)); // TravelWeb/
    $base      = '/' . trim(str_replace($docRoot, '', $proyDir), '/');
    return $base . '/' . ltrim($ruta, '/');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mare Nostrum Viajes — Tu aventura mediterránea comienza aquí</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<!-- ════════════════════════════════════════════
     HEADER
════════════════════════════════════════════ -->
<header class="site-header">
  <div class="header-inner">

    <a href="index.php" class="logo">
      <div class="logo-icon">⚓</div>
      <span class="logo-text">Mare <span>Nostrum</span></span>
    </a>

    <nav class="main-nav">
      <ul>
        <li><a href="index.php" class="activo">Inicio</a></li>
        <li><a href="#destinos">Destinos</a></li>
        <li><a href="resultados.php">Paquetes</a></li>
        <li><a href="resultados.php?categoria=Crucero">Cruceros</a></li>
        <li><a href="resultados.php?categoria=Luna+de+miel">Luna de miel</a></li>
        <li><a href="resultados.php?categoria=Familiar">Familiar</a></li>
        <li><a href="#contacto">Contacto</a></li>
      </ul>
    </nav>

    <div class="header-cta">
      <a href="tel:+34900123456" class="btn btn-outline">📞 900 123 456</a>
      <?php if ($ctrl->sesionActiva): ?>
        <?php if (in_array((int)($_SESSION['rol_id'] ?? 0), [1, 2])): ?>
          <a href="admin/index.php" class="btn btn-dorado">⚙️ Admin</a>
        <?php else: ?>
          <span class="btn btn-dorado" style="cursor:default;">
            👤 <?= htmlspecialchars($_SESSION['nombre_usuario']) ?>
          </span>
        <?php endif; ?>
      <?php else: ?>
        <a href="login.php?tab=registro" class="btn btn-outline"
           style="border-color:rgba(255,255,255,.5);color:#fff;">
          Registrarse
        </a>
        <a href="login.php" class="btn btn-primary">Iniciar sesión</a>
      <?php endif; ?>
    </div>

  </div>
</header>


<!-- ════════════════════════════════════════════
     LAYOUT PRINCIPAL
════════════════════════════════════════════ -->
<div class="page-wrap">

  <main class="main-content">

    <!-- Flash tras registro/login -->
    <?php if (!empty($_SESSION['flash_msg'])): ?>
      <div style="background:#d4edda;color:#1a5c2a;border:1px solid #a3d9b1;
                  border-radius:10px;padding:.85rem 1.1rem;margin-bottom:1.5rem;
                  font-size:.92rem;font-weight:500;display:flex;align-items:center;gap:.6rem;">
        ✅ <?= htmlspecialchars($_SESSION['flash_msg']) ?>
      </div>
      <?php unset($_SESSION['flash_msg'], $_SESSION['flash_tipo']); ?>
    <?php endif; ?>

    <!-- HERO -->
    <section class="hero">
      <div class="hero-bg"></div>
      <div class="hero-deco"></div>
      <div class="hero-content">
        <span class="hero-badge">✦ Más de 200 destinos</span>
        <h1>Descubre el mundo con <em>Mare Nostrum</em></h1>
        <p>Diseñamos experiencias de viaje únicas adaptadas a tus sueños.
           Desde escapadas mediterráneas hasta aventuras épicas,
           tu próxima historia comienza aquí.</p>
        <div class="hero-btns">
          <a href="#destinos" class="btn btn-primary btn-lg">Explorar destinos</a>
          <a href="resultados.php" class="btn btn-outline btn-lg">Ver ofertas</a>
        </div>
      </div>
    </section>

    <!-- BUSCADOR -->
    <form action="resultados.php" method="GET" class="buscador">
      <div class="buscador-campo">
        <label for="b-destino">🌍 Destino</label>
        <input type="text" id="b-destino" name="destino"
               placeholder="Ciudad, país o viaje...">
      </div>
      <div class="buscador-campo">
        <label for="b-salida">📅 Salida</label>
        <input type="date" id="b-salida" name="salida" min="<?= date('Y-m-d') ?>">
      </div>
      <div class="buscador-campo">
        <label for="b-vuelta">📅 Vuelta</label>
        <input type="date" id="b-vuelta" name="vuelta" min="<?= date('Y-m-d') ?>">
      </div>
      <div class="buscador-campo">
        <label for="b-tipo">🗂 Tipo de viaje</label>
        <select id="b-tipo" name="categoria">
          <option value="">Cualquier tipo</option>
          <?php foreach ($ctrl->categorias as $cat): ?>
            <option value="<?= htmlspecialchars($cat) ?>">
              <?= htmlspecialchars($cat) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="buscador-campo">
        <label>&nbsp;</label>
        <button type="submit" class="btn btn-primary"
                style="width:100%;padding:.65rem 1rem;">
          🔍 Buscar
        </button>
      </div>
    </form>

    <!-- DESTINOS DESTACADOS -->
    <section id="destinos">
      <div class="seccion-titulo">
        <h2>Destinos <span>destacados</span></h2>
        <a href="resultados.php" class="ver-todos">Ver todos →</a>
      </div>

      <?php if (empty($ctrl->viajesDestacados)): ?>
        <p style="color:var(--gris);padding:2rem 0;">
          No hay destinos disponibles en este momento.
        </p>
      <?php else: ?>
      <div class="destinos-grid">
        <?php foreach ($ctrl->viajesDestacados as $v): ?>
        <article class="tarjeta-destino">
          <div class="tarjeta-img">
            <?php if (!empty($v['imagen'])): ?>
              <img src="<?= htmlspecialchars(imgUrl($v['imagen'])) ?>"
                   alt="<?= htmlspecialchars($v['nombre']) ?>"
                   style="width:100%;height:100%;object-fit:cover;">
            <?php else: ?>
            <div class="imagen-placeholder"
                 style="background:<?= htmlspecialchars($v['color']) ?>22;">
              <?= $v['emoji'] ?>
            </div>
            <?php endif; ?>
            <?php if (!empty($v['badge'])): ?>
              <span class="tarjeta-badge"><?= htmlspecialchars($v['badge']) ?></span>
            <?php endif; ?>
          </div>
          <div class="tarjeta-body">
            <h3><?= htmlspecialchars($v['nombre']) ?></h3>
            <div class="tarjeta-meta">
              <span>⏱ <?= htmlspecialchars($v['duracion']) ?></span>
              <span class="estrellas">
                <?= MenuController::estrellas((int)$v['rating']) ?>
              </span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;">
              <div class="tarjeta-precio">
                <?= htmlspecialchars($v['precio']) ?>€ <small>/ persona</small>
              </div>
              <?php if ($ctrl->sesionActiva): ?>
                <a href="reservar.php?viaje=<?= $v['id'] ?>" class="btn btn-primary"
                   style="padding:.4rem .9rem;font-size:.82rem;">
                  Reservar
                </a>
              <?php else: ?>
                <a href="login.php" class="btn btn-primary"
                   style="padding:.4rem .9rem;font-size:.82rem;">
                  Reservar
                </a>
              <?php endif; ?>
            </div>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </section>

    <!-- BANNER OFERTA -->
    <div class="oferta-banner" id="paquetes">
      <div class="oferta-txt">
        <h3>🔥 Oferta especial de verano</h3>
        <p>Reserva antes del 30 de junio y obtén un descuento en paquetes seleccionados.<br>
           Vuelo + hotel + traslados incluidos. Usa el código <strong>VERANO25</strong>.</p>
        <a href="resultados.php" class="btn btn-outline"
           style="margin-top:1rem;border-color:rgba(255,255,255,.6);color:#fff;">
          Ver paquetes →
        </a>
      </div>
      <div class="oferta-descuento">−25%</div>
    </div>

    <!-- TESTIMONIOS -->
    <section>
      <div class="seccion-titulo">
        <h2>Lo que dicen <span>nuestros viajeros</span></h2>
      </div>
      <?php if (empty($ctrl->testimonios)): ?>
        <p style="color:var(--gris);">Aún no hay valoraciones publicadas.</p>
      <?php else: ?>
      <div class="testimonios-grid">
        <?php foreach ($ctrl->testimonios as $t): ?>
        <div class="testimonio">
          <div style="color:var(--dorado);font-size:1rem;margin-bottom:.4rem;">
            <?= str_repeat('★', (int)$t['puntuacion']) . str_repeat('☆', 5 - (int)$t['puntuacion']) ?>
          </div>
          <p>"<?= htmlspecialchars($t['texto']) ?>"</p>
          <div class="testimonio-autor">
            <div class="autor-avatar"><?= htmlspecialchars($t['inicial']) ?></div>
            <div class="autor-info">
              <strong><?= htmlspecialchars($t['nombre']) ?></strong>
              <span>📍 <?= htmlspecialchars($t['lugar']) ?></span>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </section>

  </main>


  <!-- ─── SIDEBAR ─────────────────────────────── -->
  <aside class="sidebar">

    <!-- Panel cuenta / login -->
    <div class="sidebar-card">
      <?php if ($ctrl->sesionActiva): ?>
        <div class="login-header">
          <h3>👤 Mi cuenta</h3>
          <p>Sesión iniciada</p>
        </div>
        <div class="login-body">
          <p style="font-size:.92rem;margin-bottom:1rem;">
            Hola, <strong><?= htmlspecialchars($_SESSION['nombre_usuario']) ?></strong>.
          </p>
          <?php if ($ctrl->numReservas > 0): ?>
            <p style="font-size:.82rem;color:var(--gris);margin-bottom:1rem;">
              Tienes <strong style="color:var(--coral);"><?= $ctrl->numReservas ?></strong>
              reserva<?= $ctrl->numReservas !== 1 ? 's' : '' ?> activa<?= $ctrl->numReservas !== 1 ? 's' : '' ?>.
            </p>
          <?php endif; ?>
          <?php if ($_SESSION['es_admin'] ?? 0): ?>
            <a href="admin/index.php" class="btn btn-dorado btn-full"
               style="margin-bottom:.7rem;">⚙️ Panel de administración</a>
          <?php endif; ?>
          <a href="reservar.php?accion=mis_reservas" class="btn btn-outline btn-full"
             style="border-color:#c9a84c;color:#1a2e4a;margin-bottom:.6rem;">
            📋 Mis reservas<?= $ctrl->numReservas > 0 ? ' ('.$ctrl->numReservas.')' : '' ?>
          </a>
          <form method="POST" action="index.php">
            <input type="hidden" name="accion" value="logout">
            <button type="submit" class="btn btn-primary btn-full">Cerrar sesión</button>
          </form>
        </div>

      <?php else: ?>
        <div class="login-header">
          <h3>Accede a tu cuenta</h3>
          <p>Reservas, favoritos y ofertas</p>
        </div>
        <div class="login-body">
          <p style="font-size:.87rem;color:var(--gris);margin-bottom:1.1rem;line-height:1.6;">
            Inicia sesión para gestionar tus reservas y acceder a ofertas exclusivas.
          </p>
          <a href="login.php" class="btn btn-primary btn-full"
             style="margin-bottom:.65rem;">🔑 Iniciar sesión</a>
          <a href="login.php?tab=registro" class="btn btn-outline btn-full"
             style="border-color:var(--coral);color:var(--coral);">✨ Crear cuenta gratis</a>
          <div style="background:var(--arena);border-radius:8px;padding:.7rem;
                      margin-top:.9rem;font-size:.78rem;color:var(--gris);line-height:1.6;">
            <strong>🧪 Demo:</strong><br>
            Email: <code>carlos@ejemplo.com</code><br>
            Contraseña: <code>1234</code>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Widget destinos populares -->
    <div class="sidebar-card">
      <div class="widget-header"><h4>🗺️ Destinos populares</h4></div>
      <div class="widget-body">
        <?php foreach ($ctrl->miniDestinos as $i => $m): ?>
        <div class="mini-destino">
          <div class="mini-icono"
               style="background:<?= $ctrl->paletaBg[$i % count($ctrl->paletaBg)] ?>;">
            <?= $m['emoji'] ?>
          </div>
          <div class="mini-info">
            <strong><?= htmlspecialchars($m['lugar']) ?></strong>
            <span><?= htmlspecialchars($m['noches']) ?></span>
          </div>
          <span class="mini-precio"><?= htmlspecialchars($m['precio']) ?></span>
        </div>
        <?php endforeach; ?>
        <a href="resultados.php" class="btn btn-outline btn-full"
           style="margin-top:1rem;border-color:var(--arena-dark);color:var(--azul);">
          Ver todos los destinos
        </a>
      </div>
    </div>

    <!-- Widget clima -->
    <div class="sidebar-card">
      <div class="clima-widget">
        <h4>🌡️ Clima en destinos</h4>
        <?php foreach ($ctrl->destinosClima as $i => $c): ?>
        <div class="clima-item">
          <span class="clima-emoji"><?= $ctrl->iconosMuestra[$i % 4] ?></span>
          <span class="clima-ciudad"><?= htmlspecialchars($c['ciudad']) ?></span>
          <span class="clima-temp"><?= $ctrl->tempsMuestra[$i % 4] ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Widget contacto -->
    <div class="sidebar-card">
      <div class="widget-header"><h4>📞 ¿Necesitas ayuda?</h4></div>
      <div class="widget-body">
        <p style="font-size:.85rem;color:var(--gris);margin-bottom:1rem;line-height:1.6;">
          Disponibles de lunes a domingo, de 8h a 22h.
        </p>
        <a href="tel:+34900123456" class="btn btn-primary btn-full"
           style="margin-bottom:.6rem;">📞 900 123 456</a>
        <a href="https://wa.me/34612345678" class="btn btn-full"
           style="background:#25D366;color:#fff;">💬 WhatsApp</a>
        <a href="mailto:info@marenostrum.es" class="btn btn-outline btn-full"
           style="margin-top:.6rem;border-color:var(--arena-dark);color:var(--azul);">
          ✉️ Enviar email
        </a>
      </div>
    </div>

  </aside>

</div><!-- /page-wrap -->


<!-- FOOTER -->
<footer class="site-footer" id="contacto">
  <div class="footer-inner">
    <div class="footer-brand">
      <div class="logo">
        <div class="logo-icon">⚓</div>
        <span class="logo-text">Mare <span>Nostrum</span></span>
      </div>
      <p>Tu agencia de viajes de confianza desde 2005. Más de 50.000 viajeros
         satisfechos. Miembros de IATA y AEDAVE.</p>
    </div>
    <div class="footer-col">
      <h5>Destinos</h5>
      <ul>
        <li><a href="resultados.php?categoria=Cultural">Cultural</a></li>
        <li><a href="resultados.php?categoria=Playa+y+sol">Playa y sol</a></li>
        <li><a href="resultados.php?categoria=Aventura">Aventura</a></li>
        <li><a href="resultados.php?categoria=Naturaleza">Naturaleza</a></li>
        <li><a href="resultados.php">Ver todos</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h5>Servicios</h5>
      <ul>
        <li><a href="resultados.php?categoria=Crucero">Cruceros</a></li>
        <li><a href="resultados.php?categoria=Luna+de+miel">Luna de miel</a></li>
        <li><a href="resultados.php?categoria=Familiar">Familiar</a></li>
        <li><a href="resultados.php?categoria=Esquí+y+montaña">Esquí</a></li>
        <li><a href="#">Seguros</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h5>Mi cuenta</h5>
      <ul>
        <li><a href="login.php">Iniciar sesión</a></li>
        <li><a href="login.php?tab=registro">Crear cuenta</a></li>
        <li><a href="#">Mis reservas</a></li>
        <li><a href="#">Privacidad</a></li>
        <li><a href="#">Aviso legal</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© <?= date('Y') ?> Mare Nostrum Viajes S.L. — CIF B-12345678 — Licencia CICMA 2587</span>
    <span>🌊 Hecho con ❤️ en España</span>
  </div>
</footer>

</body>
</html>
