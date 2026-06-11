<?php
// ============================================================
//  views/resenaview.php — Formulario de reseña
//  TravelWeb/views/resenaview.php
// ============================================================
/* @var ResenaController $ctrl */

if (!function_exists('imgUrl')) {
    function imgUrl(string $ruta): string {
        $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
        $proyDir = str_replace('\\', '/', dirname(__DIR__));
        $base    = '/' . trim(str_replace($docRoot, '', $proyDir), '/');
        return $base . '/' . ltrim($ruta, '/');
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dejar reseña — Mare Nostrum</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    body { background: #f0f4f8; min-height: 100vh; }

    /* ── Header ── */
    .rv-header {
      background: var(--azul);
      padding: 1rem 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .rv-header .logo-text { color: #fff; }

    /* ── Contenedor ── */
    .resena-wrap {
      max-width: 640px;
      margin: 3rem auto;
      padding: 0 1.5rem 4rem;
    }

    /* ── Tarjeta viaje ── */
    .viaje-mini {
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 2px 16px rgba(26,46,74,.09);
      overflow: hidden;
      display: grid;
      grid-template-columns: 100px 1fr;
      margin-bottom: 1.75rem;
    }
    .viaje-mini-img {
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.8rem;
      min-height: 90px;
    }
    .viaje-mini-info {
      padding: .9rem 1.1rem;
    }
    .viaje-mini-info h3 {
      font-family: var(--fuente-titulo);
      font-size: 1.05rem;
      color: var(--azul);
      margin-bottom: .2rem;
    }
    .viaje-mini-info p { font-size: .83rem; color: var(--gris); }

    /* ── Tarjeta formulario ── */
    .resena-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 2px 16px rgba(26,46,74,.09);
      padding: 2rem;
    }
    .resena-card h2 {
      font-family: var(--fuente-titulo);
      font-size: 1.25rem;
      color: var(--azul);
      margin-bottom: .3rem;
    }
    .resena-card .subtitulo {
      font-size: .85rem;
      color: var(--gris);
      margin-bottom: 1.75rem;
    }

    /* ── Estrellas interactivas ── */
    .stars-wrap {
      display: flex;
      flex-direction: row-reverse;
      justify-content: flex-end;
      gap: .3rem;
      margin-bottom: 1.5rem;
    }
    .stars-wrap input[type="radio"] { display: none; }
    .stars-wrap label {
      font-size: 2.4rem;
      color: var(--arena-dark);
      cursor: pointer;
      transition: color .15s, transform .15s;
      line-height: 1;
    }
    /* Colorear estrella hover y las anteriores (flex-row-reverse invierte el orden) */
    .stars-wrap label:hover,
    .stars-wrap label:hover ~ label,
    .stars-wrap input:checked ~ label {
      color: var(--dorado);
      transform: scale(1.15);
    }
    .stars-label {
      font-size: .78rem;
      font-weight: 700;
      letter-spacing: .05em;
      text-transform: uppercase;
      color: var(--gris);
      margin-bottom: .5rem;
      display: block;
    }
    .stars-hint {
      font-size: .82rem;
      color: var(--gris);
      margin-top: -.75rem;
      margin-bottom: 1.25rem;
      min-height: 1.2em;
    }
    .error-msg {
      font-size: .75rem;
      color: var(--coral-dark);
      margin-top: .3rem;
    }

    /* ── Textarea ── */
    .campo-grupo { margin-bottom: 1rem; }
    .campo-grupo label {
      display: block;
      font-size: .78rem;
      font-weight: 700;
      letter-spacing: .05em;
      text-transform: uppercase;
      color: var(--gris);
      margin-bottom: .4rem;
    }
    .campo-grupo textarea {
      width: 100%;
      padding: .75rem 1rem;
      border: 1.5px solid var(--arena-dark);
      border-radius: 10px;
      font-family: var(--fuente-cuerpo);
      font-size: .95rem;
      color: var(--azul);
      background: var(--arena);
      resize: vertical;
      min-height: 120px;
      outline: none;
      transition: border-color .2s, box-shadow .2s;
    }
    .campo-grupo textarea:focus {
      border-color: var(--coral);
      box-shadow: 0 0 0 3px rgba(232,115,90,.12);
      background: #fff;
    }
    .campo-grupo textarea.invalido { border-color: var(--coral) !important; }
    .char-count { font-size: .75rem; color: var(--gris); text-align: right; margin-top: .25rem; }

    /* ── Alerta ── */
    .alerta {
      padding: .8rem 1rem;
      border-radius: 10px;
      margin-bottom: 1.25rem;
      font-size: .9rem;
      display: flex;
      align-items: center;
      gap: .5rem;
      font-weight: 500;
    }
    .alerta-error { background: #fce8e6; color: #8a1a1a; border: 1px solid #f5b4ae; }
    .alerta-exito { background: #d4edda; color: #1a5c2a; border: 1px solid #a3d9b1; }

    /* ── Confirmación ── */
    .confirmacion {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 4px 30px rgba(26,46,74,.12);
      padding: 3rem 2rem;
      text-align: center;
    }
    .conf-icon {
      font-size: 4rem;
      margin-bottom: 1rem;
    }
    .confirmacion h2 {
      font-family: var(--fuente-titulo);
      font-size: 1.6rem;
      color: var(--azul);
      margin-bottom: .5rem;
    }
    .confirmacion p { color: var(--gris); margin-bottom: 1.5rem; }
    .estrellas-grande { font-size: 2rem; color: var(--dorado); margin-bottom: 1rem; }
    .conf-comentario {
      background: var(--arena);
      border-left: 4px solid var(--dorado);
      border-radius: 0 10px 10px 0;
      padding: 1rem 1.25rem;
      font-style: italic;
      color: var(--azul);
      margin-bottom: 1.5rem;
      font-size: .95rem;
      line-height: 1.7;
      text-align: left;
    }
    .conf-acciones { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }

    /* ── Error / No permitido ── */
    .error-box {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 2px 16px rgba(26,46,74,.09);
      padding: 3rem 2rem;
      text-align: center;
    }
    .error-box .icon { font-size: 3rem; margin-bottom: 1rem; }
    .error-box h2 { font-family: var(--fuente-titulo); font-size: 1.3rem; color: var(--azul); margin-bottom: .5rem; }
    .error-box p { color: var(--gris); margin-bottom: 1.5rem; }
  </style>
</head>
<body>

<!-- Header -->
<header class="rv-header">
  <a href="index.php" class="logo">
    <div class="logo-icon">⚓</div>
    <span class="logo-text">Mare <span>Nostrum</span></span>
  </a>
  <a href="reservar.php?accion=mis_reservas"
     class="btn btn-outline" style="border-color:rgba(255,255,255,.4);color:#fff;padding:.45rem 1rem;font-size:.88rem;">
    ← Mis reservas
  </a>
</header>

<div class="resena-wrap">

<?php
// ════════════════════════════════════════════════════════════
//  MODO: ERROR / NO PERMITIDO
// ════════════════════════════════════════════════════════════
if ($ctrl->modo === 'error'): ?>

  <div class="error-box">
    <div class="icon">⚠️</div>
    <h2>No es posible dejar esta reseña</h2>
    <p><?= htmlspecialchars($ctrl->mensaje) ?></p>
    <a href="reservar.php?accion=mis_reservas" class="btn btn-primary">← Mis reservas</a>
  </div>

<?php
// ════════════════════════════════════════════════════════════
//  MODO: FORMULARIO
// ════════════════════════════════════════════════════════════
elseif ($ctrl->modo === 'formulario' && !empty($ctrl->reserva)):
    $r = $ctrl->reserva;
?>

  <!-- Mini tarjeta del viaje -->
  <div class="viaje-mini">
    <div class="viaje-mini-img" style="background:<?= htmlspecialchars($r['color_hex']) ?>22;">
      <?php if (!empty($r['imagen'])): ?>
        <img src="<?= htmlspecialchars(imgUrl($r['imagen'])) ?>"
             alt="<?= htmlspecialchars($r['viaje_nombre']) ?>"
             style="width:100%;height:100%;object-fit:cover;">
      <?php else: ?>
        <?= $r['emoji'] ?>
      <?php endif; ?>
    </div>
    <div class="viaje-mini-info">
      <h3><?= htmlspecialchars($r['viaje_nombre']) ?></h3>
      <p>📍 <?= htmlspecialchars($r['ciudad']) ?>, <?= htmlspecialchars($r['pais']) ?></p>
      <p>📎 <?= htmlspecialchars($r['localizador']) ?> &nbsp;·&nbsp;
         <?= date('d/m/Y', strtotime($r['fecha_salida'])) ?> → <?= date('d/m/Y', strtotime($r['fecha_vuelta'])) ?>
      </p>
    </div>
  </div>

  <!-- Formulario de reseña -->
  <div class="resena-card">
    <h2>⭐ Deja tu reseña</h2>
    <p class="subtitulo">Tu opinión ayuda a otros viajeros a elegir mejor.</p>

    <?php if (!empty($ctrl->errores)): ?>
      <div class="alerta alerta-error">⚠️ Revisa los campos marcados antes de enviar.</div>
    <?php endif; ?>

    <form method="POST" action="resena.php?reserva=<?= $r['reserva_id'] ?>">
      <input type="hidden" name="accion_form" value="crear_resena">
      <input type="hidden" name="reserva_id" value="<?= $r['reserva_id'] ?>">

      <!-- Estrellas interactivas -->
      <span class="stars-label">Puntuación *</span>
      <div class="stars-wrap" id="stars-wrap">
        <?php for ($i = 5; $i >= 1; $i--): ?>
          <input type="radio" name="puntuacion" id="star<?= $i ?>"
                 value="<?= $i ?>"
                 <?= $ctrl->puntuacion === $i ? 'checked' : '' ?>>
          <label for="star<?= $i ?>" title="<?= $i ?> estrella<?= $i > 1 ? 's' : '' ?>">★</label>
        <?php endfor; ?>
      </div>
      <div class="stars-hint" id="stars-hint">
        <?php
        $hints = ['','Muy malo','Regular','Bueno','Muy bueno','Excelente'];
        echo $ctrl->puntuacion > 0 ? $hints[$ctrl->puntuacion] : 'Haz clic para puntuar';
        ?>
      </div>
      <?php if (isset($ctrl->errores['puntuacion'])): ?>
        <div class="error-msg">⚠ <?= htmlspecialchars($ctrl->errores['puntuacion']) ?></div>
      <?php endif; ?>

      <!-- Comentario -->
      <div class="campo-grupo" style="margin-top:.5rem;">
        <label for="comentario">Tu comentario *</label>
        <textarea id="comentario" name="comentario"
                  maxlength="1000"
                  placeholder="Cuéntanos cómo fue tu experiencia..."
                  oninput="actualizarContador(this)"
                  class="<?= isset($ctrl->errores['comentario']) ? 'invalido' : '' ?>"><?= htmlspecialchars($ctrl->comentario) ?></textarea>
        <div class="char-count">
          <span id="char-count"><?= mb_strlen($ctrl->comentario) ?></span>/1000 caracteres
        </div>
        <?php if (isset($ctrl->errores['comentario'])): ?>
          <div class="error-msg">⚠ <?= htmlspecialchars($ctrl->errores['comentario']) ?></div>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:.5rem;">
        Publicar reseña ⭐
      </button>
    </form>
  </div>

<?php
// ════════════════════════════════════════════════════════════
//  MODO: CONFIRMACIÓN
// ════════════════════════════════════════════════════════════
elseif ($ctrl->modo === 'confirmacion'): ?>

  <div class="confirmacion">
    <div class="conf-icon">🎉</div>
    <h2>¡Gracias por tu reseña!</h2>
    <p>Tu opinión ya está publicada y ayudará a otros viajeros.</p>

    <div class="estrellas-grande">
      <?= str_repeat('★', $ctrl->puntuacion) . str_repeat('☆', 5 - $ctrl->puntuacion) ?>
    </div>

    <div class="conf-comentario">
      "<?= htmlspecialchars($ctrl->comentario) ?>"
    </div>

    <div class="conf-acciones">
      <a href="reservar.php?accion=mis_reservas" class="btn btn-primary">📋 Mis reservas</a>
      <a href="resultados.php" class="btn btn-outline"
         style="border-color:var(--arena-dark);color:var(--azul);">Buscar más viajes</a>
      <a href="index.php" class="btn btn-outline"
         style="border-color:var(--arena-dark);color:var(--azul);">← Inicio</a>
    </div>
  </div>

<?php endif; ?>

</div><!-- /resena-wrap -->

<script>
// ── Hints de puntuación ──────────────────────────────────────────────
const hints   = ['','Muy malo','Regular','Bueno','Muy bueno','Excelente'];
const hintEl  = document.getElementById('stars-hint');
const radios  = document.querySelectorAll('.stars-wrap input[type="radio"]');
const labels  = document.querySelectorAll('.stars-wrap label');

labels.forEach((lbl, idx) => {
  const val = 5 - idx; // flex-row-reverse invierte el orden
  lbl.addEventListener('mouseenter', () => { hintEl.textContent = hints[val]; });
  lbl.addEventListener('mouseleave', () => {
    const checked = document.querySelector('.stars-wrap input:checked');
    hintEl.textContent = checked ? hints[parseInt(checked.value)] : 'Haz clic para puntuar';
  });
});

radios.forEach(r => {
  r.addEventListener('change', () => { hintEl.textContent = hints[parseInt(r.value)]; });
});

// ── Contador de caracteres ───────────────────────────────────────────
function actualizarContador(textarea) {
  document.getElementById('char-count').textContent = textarea.value.length;
}
</script>

</body>
</html>
