<?php
// ============================================================
//  views/reservaview.php
//  TravelWeb/views/reservaview.php
// ============================================================
/* @var ReservaController $ctrl */

if (!function_exists('imgUrl')) {
    function imgUrl(string $ruta): string {
        $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
        $proyDir = str_replace('\\', '/', dirname(__DIR__));
        $base    = '/' . trim(str_replace($docRoot, '', $proyDir), '/');
        return $base . '/' . ltrim($ruta, '/');
    }
}

$regimenLabel = [
    'AD'=>'Aloj. + desayuno','MP'=>'Media pensión',
    'PC'=>'Pensión completa','AI'=>'Todo incluido','SA'=>'Sin alojamiento',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>
    <?= $ctrl->modo === 'mis_reservas' ? 'Mis Reservas' : 'Reservar viaje' ?>
    — Mare Nostrum
  </title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    body { background: #f0f4f8; }

    /* ── Header ── */
    .rv-header {
      background: var(--azul);
      padding: 1rem 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
    }
    .rv-header .logo-text { color: #fff; }
    .rv-header nav { display:flex; gap:.75rem; }

    /* ── Contenedor ── */
    .rv-wrap {
      max-width: 860px;
      margin: 2.5rem auto;
      padding: 0 1.5rem 4rem;
    }

    /* ── Tarjeta viaje resumen ── */
    .viaje-resumen {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 2px 16px rgba(26,46,74,.1);
      overflow: hidden;
      display: grid;
      grid-template-columns: 160px 1fr;
      margin-bottom: 1.75rem;
    }
    .viaje-resumen-img {
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 4rem;
      min-height: 140px;
    }
    .viaje-resumen-info {
      padding: 1.25rem 1.5rem;
    }
    .viaje-resumen-info h2 {
      font-family: var(--fuente-titulo);
      font-size: 1.3rem;
      color: var(--azul);
      margin-bottom: .25rem;
    }
    .viaje-resumen-info .destino {
      font-size: .88rem;
      color: var(--gris);
      margin-bottom: .75rem;
    }
    .viaje-tags { display:flex; flex-wrap:wrap; gap:.4rem; }
    .viaje-tag {
      background: var(--arena);
      color: var(--azul-med);
      font-size: .72rem;
      font-weight: 600;
      padding: .2rem .6rem;
      border-radius: 50px;
    }

    /* ── Formulario de reserva ── */
    .rv-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 2px 16px rgba(26,46,74,.1);
      padding: 1.75rem 2rem;
      margin-bottom: 1.5rem;
    }
    .rv-card h3 {
      font-family: var(--fuente-titulo);
      font-size: 1.1rem;
      color: var(--azul);
      margin-bottom: 1.25rem;
      padding-bottom: .75rem;
      border-bottom: 1px solid var(--arena-dark);
    }
    .rv-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }
    .rv-grid .span2 { grid-column: 1/-1; }

    .campo-grupo label {
      display:block;
      font-size:.77rem;
      font-weight:700;
      letter-spacing:.05em;
      text-transform:uppercase;
      color:var(--gris);
      margin-bottom:.35rem;
    }
    .campo-grupo select,
    .campo-grupo input,
    .campo-grupo textarea {
      width:100%;
      padding:.65rem .9rem;
      border:1.5px solid var(--arena-dark);
      border-radius:9px;
      font-family:var(--fuente-cuerpo);
      font-size:.93rem;
      color:var(--azul);
      background:var(--arena);
      outline:none;
      transition:border-color .2s, box-shadow .2s;
    }
    .campo-grupo select:focus,
    .campo-grupo input:focus,
    .campo-grupo textarea:focus {
      border-color:var(--coral);
      box-shadow:0 0 0 3px rgba(232,115,90,.12);
      background:#fff;
    }
    .campo-grupo textarea { resize:vertical; min-height:80px; }
    .campo-grupo.error select,
    .campo-grupo.error input { border-color:var(--coral) !important; }
    .campo-error-msg {
      font-size:.75rem; color:var(--coral-dark);
      margin-top:.3rem;
    }

    /* ── Resumen precio ── */
    .precio-resumen {
      background: linear-gradient(135deg, var(--azul) 0%, var(--azul-med) 100%);
      border-radius: 14px;
      padding: 1.5rem;
      color: #fff;
    }
    .precio-resumen h3 { color:#fff; border-bottom-color:rgba(255,255,255,.2); }
    .precio-linea {
      display: flex;
      justify-content: space-between;
      font-size: .9rem;
      padding: .4rem 0;
      border-bottom: 1px solid rgba(255,255,255,.1);
    }
    .precio-linea:last-child { border:none; }
    .precio-total-linea {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: .75rem;
      padding-top: .75rem;
      border-top: 2px solid rgba(255,255,255,.3);
    }
    .precio-total-label { font-size:.9rem; opacity:.85; }
    .precio-total-valor {
      font-family: var(--fuente-titulo);
      font-size: 1.8rem;
      color: var(--dorado);
    }

    /* ── Alerta ── */
    .alerta {
      padding:.8rem 1rem;
      border-radius:10px;
      margin-bottom:1.25rem;
      font-size:.9rem;
      font-weight:500;
      display:flex;
      align-items:center;
      gap:.5rem;
    }
    .alerta-error { background:#fce8e6;color:#8a1a1a;border:1px solid #f5b4ae; }
    .alerta-exito { background:#d4edda;color:#1a5c2a;border:1px solid #a3d9b1; }

    /* ── Confirmación ── */
    .confirmacion-box {
      background:#fff;
      border-radius:20px;
      box-shadow:0 4px 30px rgba(26,46,74,.12);
      padding:3rem 2rem;
      text-align:center;
    }
    .confirmacion-box .check-icon {
      width:80px; height:80px;
      background:var(--coral);
      border-radius:50%;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:2.2rem;
      margin:0 auto 1.5rem;
    }
    .confirmacion-box h2 {
      font-family:var(--fuente-titulo);
      font-size:1.75rem;
      color:var(--azul);
      margin-bottom:.5rem;
    }
    .localizador-box {
      display:inline-block;
      background:var(--arena);
      border:2px dashed var(--dorado);
      border-radius:12px;
      padding:.75rem 2rem;
      font-family:monospace;
      font-size:1.5rem;
      font-weight:700;
      color:var(--azul);
      letter-spacing:.1em;
      margin:1rem 0 1.5rem;
    }
    .conf-detalles {
      display:grid;
      grid-template-columns:1fr 1fr;
      gap:.75rem;
      text-align:left;
      background:var(--arena);
      border-radius:12px;
      padding:1.25rem;
      margin-bottom:1.5rem;
      font-size:.9rem;
    }
    .conf-item strong { display:block; font-size:.75rem; color:var(--gris); font-weight:600; text-transform:uppercase; letter-spacing:.04em; margin-bottom:.2rem; }
    .conf-acciones { display:flex; gap:1rem; justify-content:center; flex-wrap:wrap; }

    /* ── Mis reservas ── */
    .mis-res-titulo {
      font-family:var(--fuente-titulo);
      font-size:1.5rem;
      color:var(--azul);
      margin-bottom:1.5rem;
      display:flex;
      align-items:center;
      gap:.75rem;
    }
    .mis-res-titulo span {
      background:var(--coral);
      color:#fff;
      font-family:var(--fuente-cuerpo);
      font-size:.8rem;
      font-weight:700;
      padding:.2rem .65rem;
      border-radius:50px;
    }

    .reserva-card {
      background:#fff;
      border-radius:16px;
      box-shadow:0 2px 16px rgba(26,46,74,.08);
      overflow:hidden;
      display:grid;
      grid-template-columns:120px 1fr auto;
      margin-bottom:1.1rem;
      transition:transform .2s, box-shadow .2s;
    }
    .reserva-card:hover { transform:translateY(-2px); box-shadow:0 6px 24px rgba(26,46,74,.13); }

    .rc-destino-img {
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:2.8rem;
      min-height:120px;
    }
    .rc-info-body { padding:1rem 1.25rem; }
    .rc-info-body h3 { font-family:var(--fuente-titulo); font-size:1.05rem; color:var(--azul); margin-bottom:.2rem; }
    .rc-info-body .rc-loc { font-size:.75rem; color:var(--gris); font-family:monospace; margin-bottom:.5rem; }
    .rc-fechas { font-size:.84rem; color:var(--azul-med); margin-bottom:.5rem; }
    .rc-pax { font-size:.82rem; color:var(--gris); }

    .rc-derecho {
      display:flex;
      flex-direction:column;
      align-items:flex-end;
      justify-content:center;
      padding:1rem 1.25rem;
      gap:.5rem;
      border-left:1px solid var(--arena-dark);
      min-width:140px;
    }
    .rc-precio-total {
      font-family:var(--fuente-titulo);
      font-size:1.35rem;
      color:var(--coral);
    }

    .sin-reservas {
      text-align:center;
      padding:4rem 2rem;
      background:#fff;
      border-radius:16px;
      box-shadow:0 2px 16px rgba(26,46,74,.07);
    }
    .sin-reservas .emoji { font-size:3rem; margin-bottom:1rem; }
    .sin-reservas h3 { font-family:var(--fuente-titulo); font-size:1.3rem; color:var(--azul); margin-bottom:.5rem; }
    .sin-reservas p { color:var(--gris); margin-bottom:1.5rem; }

    @media(max-width:640px){
      .rv-grid { grid-template-columns:1fr; }
      .viaje-resumen { grid-template-columns:1fr; }
      .reserva-card { grid-template-columns:1fr; }
      .rc-derecho { border-left:none; border-top:1px solid var(--arena-dark); flex-direction:row; flex-wrap:wrap; }
      .conf-detalles { grid-template-columns:1fr; }
    }
  </style>
</head>
<body>

<!-- Header -->
<header class="rv-header">
  <a href="index.php" class="logo">
    <div class="logo-icon">⚓</div>
    <span class="logo-text">Mare <span>Nostrum</span></span>
  </a>
  <nav>
    <a href="reservar.php?accion=mis_reservas"
       class="btn btn-outline" style="border-color:rgba(255,255,255,.4);color:#fff;padding:.45rem 1rem;font-size:.88rem;">
      📋 Mis reservas
    </a>
    <a href="index.php" class="btn btn-primary" style="padding:.45rem 1rem;font-size:.88rem;">
      ← Inicio
    </a>
  </nav>
</header>

<div class="rv-wrap">

<?php
// ════════════════════════════════════════════════════════════
//  MODO: FORMULARIO DE RESERVA
// ════════════════════════════════════════════════════════════
if ($ctrl->modo === 'formulario' && !empty($ctrl->viaje)):
    $v = $ctrl->viaje;
?>

  <!-- Resumen del viaje -->
  <div class="viaje-resumen">
    <div class="viaje-resumen-img" style="background:<?= htmlspecialchars($v['color_hex']) ?>22;">
      <?php if (!empty($v['imagen'])): ?>
        <img src="<?= htmlspecialchars(imgUrl($v['imagen'])) ?>"
             alt="<?= htmlspecialchars($v['nombre']) ?>"
             style="width:100%;height:100%;object-fit:cover;">
      <?php else: ?>
        <?= $v['emoji'] ?>
      <?php endif; ?>
    </div>
    <div class="viaje-resumen-info">
      <h2><?= htmlspecialchars($v['nombre']) ?></h2>
      <p class="destino">📍 <?= htmlspecialchars($v['ciudad']) ?>, <?= htmlspecialchars($v['pais']) ?></p>
      <div class="viaje-tags">
        <span class="viaje-tag">⏱ <?= $v['duracion_noches'] ?> noches</span>
        <?php if ($v['incluye_vuelo']):   ?><span class="viaje-tag">✈️ Vuelo</span><?php endif; ?>
        <?php if ($v['incluye_hotel']):   ?><span class="viaje-tag">🏨 Hotel</span><?php endif; ?>
        <?php if ($v['incluye_traslado']): ?><span class="viaje-tag">🚌 Traslado</span><?php endif; ?>
        <span class="viaje-tag">🍽️ <?= $regimenLabel[$v['regimen']] ?? $v['regimen'] ?></span>
        <span class="viaje-tag" style="background:var(--coral);color:#fff;">
          desde <?= number_format($v['precio_base'], 0, ',', '.') ?>€/pax
        </span>
      </div>
    </div>
  </div>

  <?php if (!empty($ctrl->errores)): ?>
    <div class="alerta alerta-error">⚠️ Revisa los campos marcados antes de continuar.</div>
  <?php endif; ?>

  <form method="POST" action="reservar.php" id="form-reserva">
    <input type="hidden" name="accion_form" value="crear_reserva">
    <input type="hidden" name="viaje_id"   value="<?= $v['id'] ?>">

    <!-- Fechas disponibles -->
    <div class="rv-card">
      <h3>📅 Selecciona tu fecha de salida</h3>

      <?php if (empty($ctrl->salidas)): ?>
        <p style="color:var(--gris);font-size:.9rem;">
          No hay salidas disponibles próximamente para este viaje.
          <a href="resultados.php" style="color:var(--coral);">Ver otros viajes</a>
        </p>
      <?php else: ?>
        <div class="campo-grupo <?= isset($ctrl->errores['salida_id']) ? 'error' : '' ?>">
          <label>Fecha de salida *</label>
          <select name="salida_id" id="salida-select" onchange="actualizarPrecio()">
            <option value="">— Elige una fecha —</option>
            <?php foreach ($ctrl->salidas as $s):
              $precioExtra = (float)$s['precio_extra'] > 0 ? ' (+'.number_format($s['precio_extra'],0,',','.').'€)' : '';
              $plazasInfo  = $s['estado'] === 'pocas_plazas' ? ' ⚠ '.$s['plazas_libres'].' plazas' : '';
              $selected    = ((int)($ctrl->datosForm['salidaId'] ?? 0) === (int)$s['id']) ? 'selected' : '';
            ?>
            <option value="<?= $s['id'] ?>"
                    data-precio-extra="<?= $s['precio_extra'] ?>"
                    data-salida="<?= $s['fecha_salida'] ?>"
                    data-vuelta="<?= $s['fecha_vuelta'] ?>"
                    <?= $selected ?>>
              <?= date('d/m/Y', strtotime($s['fecha_salida'])) ?>
              → <?= date('d/m/Y', strtotime($s['fecha_vuelta'])) ?>
              <?= $precioExtra . $plazasInfo ?>
            </option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($ctrl->errores['salida_id'])): ?>
            <div class="campo-error-msg">⚠ <?= htmlspecialchars($ctrl->errores['salida_id']) ?></div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Viajeros -->
    <div class="rv-card">
      <h3>👥 Número de viajeros</h3>
      <div class="rv-grid">
        <div class="campo-grupo <?= isset($ctrl->errores['num_adultos']) ? 'error' : '' ?>">
          <label>Adultos *</label>
          <input type="number" name="num_adultos" id="num-adultos"
                 min="1" max="20" value="<?= (int)($ctrl->datosForm['adultos'] ?? 1) ?>"
                 onchange="actualizarPrecio()" required>
          <?php if (isset($ctrl->errores['num_adultos'])): ?>
            <div class="campo-error-msg">⚠ <?= htmlspecialchars($ctrl->errores['num_adultos']) ?></div>
          <?php endif; ?>
        </div>
        <div class="campo-grupo <?= isset($ctrl->errores['num_ninos']) ? 'error' : '' ?>">
          <label>Niños (menores de 12)</label>
          <input type="number" name="num_ninos" id="num-ninos"
                 min="0" max="10" value="<?= (int)($ctrl->datosForm['ninos'] ?? 0) ?>"
                 onchange="actualizarPrecio()">
          <?php if (isset($ctrl->errores['num_ninos'])): ?>
            <div class="campo-error-msg">⚠ <?= htmlspecialchars($ctrl->errores['num_ninos']) ?></div>
          <?php endif; ?>
        </div>
        <div class="campo-grupo span2">
          <label>Notas o peticiones especiales (opcional)</label>
          <textarea name="notas" placeholder="Dieta especial, necesidades de accesibilidad, habitación preferida..."><?= htmlspecialchars($ctrl->datosForm['notas'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <!-- Resumen precio -->
    <div class="rv-card precio-resumen">
      <h3>💶 Resumen del precio</h3>
      <div class="precio-linea">
        <span>Precio base por persona</span>
        <span id="precio-base-label"><?= number_format($v['precio_base'], 0, ',', '.') ?>€</span>
      </div>
      <div class="precio-linea" id="linea-extra" style="display:none;">
        <span>Suplemento fecha</span>
        <span id="precio-extra-label">0€</span>
      </div>
      <div class="precio-linea">
        <span>Viajeros</span>
        <span id="viajeros-label">1</span>
      </div>
      <div class="precio-total-linea">
        <span class="precio-total-label">Total estimado</span>
        <span class="precio-total-valor" id="precio-total"><?= number_format($v['precio_base'], 0, ',', '.') ?>€</span>
      </div>
    </div>

    <?php if (!empty($ctrl->salidas)): ?>
    <button type="submit" class="btn btn-primary btn-lg btn-full" style="margin-top:.5rem;">
      Confirmar reserva →
    </button>
    <?php endif; ?>
  </form>


<?php
// ════════════════════════════════════════════════════════════
//  MODO: CONFIRMACIÓN
// ════════════════════════════════════════════════════════════
elseif ($ctrl->modo === 'confirmacion'):
    $rc = $ctrl->reservaCreada;
?>

  <div class="confirmacion-box">
    <div class="check-icon">✅</div>
    <h2>¡Reserva realizada con éxito!</h2>
    <p style="color:var(--gris);margin-bottom:.5rem;">Tu número de localizador es:</p>
    <div class="localizador-box"><?= htmlspecialchars($rc['localizador']) ?></div>
    <p style="color:var(--gris);font-size:.88rem;margin-bottom:1.5rem;">
      Guarda este localizador — lo necesitarás para cualquier consulta sobre tu reserva.
    </p>

    <div class="conf-detalles">
      <div class="conf-item">
        <strong>Viaje</strong>
        <?= htmlspecialchars($rc['emoji']) ?> <?= htmlspecialchars($rc['viaje_nombre']) ?>
      </div>
      <div class="conf-item">
        <strong>Destino</strong>
        <?= htmlspecialchars($rc['ciudad']) ?>, <?= htmlspecialchars($rc['pais']) ?>
      </div>
      <div class="conf-item">
        <strong>Salida</strong>
        <?= date('d/m/Y', strtotime($rc['fecha_salida'])) ?>
      </div>
      <div class="conf-item">
        <strong>Vuelta</strong>
        <?= date('d/m/Y', strtotime($rc['fecha_vuelta'])) ?>
      </div>
      <div class="conf-item">
        <strong>Viajeros</strong>
        <?= $rc['num_adultos'] ?> adulto<?= $rc['num_adultos'] !== 1 ? 's' : '' ?>
        <?= $rc['num_ninos'] > 0 ? '+ '.$rc['num_ninos'].' niño'.($rc['num_ninos']!==1?'s':'') : '' ?>
      </div>
      <div class="conf-item">
        <strong>Total</strong>
        <span style="color:var(--coral);font-weight:700;font-size:1.1rem;">
          <?= number_format($rc['precio_total'], 2, ',', '.') ?>€
        </span>
      </div>
      <?php if ($rc['notas']): ?>
      <div class="conf-item" style="grid-column:1/-1;">
        <strong>Notas</strong>
        <?= htmlspecialchars($rc['notas']) ?>
      </div>
      <?php endif; ?>
    </div>

    <p style="background:var(--arena);border-radius:10px;padding:.85rem;font-size:.84rem;color:var(--gris);margin-bottom:1.5rem;line-height:1.6;">
      📧 Tu reserva está <strong>pendiente de confirmación</strong>. Recibirás un email cuando nuestros agentes la confirmen.
    </p>

    <div class="conf-acciones">
      <a href="reservar.php?accion=mis_reservas" class="btn btn-primary">📋 Ver mis reservas</a>
      <a href="resultados.php" class="btn btn-outline" style="border-color:var(--arena-dark);color:var(--azul);">Buscar más viajes</a>
      <a href="index.php" class="btn btn-outline" style="border-color:var(--arena-dark);color:var(--azul);">← Inicio</a>
    </div>
  </div>


<?php
// ════════════════════════════════════════════════════════════
//  MODO: MIS RESERVAS
// ════════════════════════════════════════════════════════════
elseif ($ctrl->modo === 'mis_reservas'):
?>

  <?php if ($ctrl->mensaje !== ''): ?>
    <div class="alerta alerta-<?= $ctrl->tipoMensaje ?>" style="margin-bottom:1.25rem;">
      <?= $ctrl->tipoMensaje === 'exito' ? '✅' : '⚠️' ?>
      <?= htmlspecialchars($ctrl->mensaje) ?>
    </div>
  <?php endif; ?>

  <div class="mis-res-titulo">
    📋 Mis reservas
    <span><?= count($ctrl->misReservas) ?></span>
  </div>

  <?php if (empty($ctrl->misReservas)): ?>
    <div class="sin-reservas">
      <div class="emoji">✈️</div>
      <h3>Aún no tienes reservas</h3>
      <p>Explora nuestros destinos y reserva tu próxima aventura.</p>
      <a href="resultados.php" class="btn btn-primary">Buscar viajes</a>
    </div>

  <?php else: ?>
    <?php foreach ($ctrl->misReservas as $r): ?>
    <div class="reserva-card">

      <div class="rc-destino-img" style="background:<?= htmlspecialchars($r['color_hex']) ?>22;">
        <?php if (!empty($r['imagen'])): ?>
          <img src="<?= htmlspecialchars(imgUrl($r['imagen'])) ?>"
               alt="<?= htmlspecialchars($r['viaje_nombre']) ?>"
               style="width:100%;height:100%;object-fit:cover;">
        <?php else: ?>
          <?= $r['emoji'] ?>
        <?php endif; ?>
      </div>

      <div class="rc-info-body">
        <h3><?= htmlspecialchars($r['viaje_nombre']) ?></h3>
        <div class="rc-loc">📎 <?= htmlspecialchars($r['localizador']) ?></div>
        <div class="rc-fechas">
          📅 <?= date('d/m/Y', strtotime($r['fecha_salida'])) ?>
          → <?= date('d/m/Y', strtotime($r['fecha_vuelta'])) ?>
        </div>
        <div class="rc-pax">
          👥 <?= $r['num_adultos'] ?> adulto<?= $r['num_adultos'] !== 1 ? 's' : '' ?>
          <?= $r['num_ninos'] > 0 ? '+ '.$r['num_ninos'].' niño'.($r['num_ninos']!==1?'s':'') : '' ?>
          &nbsp;·&nbsp;
          📍 <?= htmlspecialchars($r['ciudad']) ?>, <?= htmlspecialchars($r['pais']) ?>
        </div>
      </div>

      <div class="rc-derecho">
        <?= ReservaController::badgeEstado($r['estado']) ?>
        <div class="rc-precio-total">
          <?= number_format($r['precio_total'], 0, ',', '.') ?>€
        </div>
        <?php if (in_array($r['estado'], ['pendiente', 'confirmada'])): ?>
          <a href="reservar.php?accion=cancelar&id=<?= $r['id'] ?>"
             class="btn-xs" style="background:#fce8e6;color:#8a1a1a;padding:.3rem .7rem;border-radius:6px;font-size:.75rem;font-weight:600;text-decoration:none;"
             onclick="return confirm('¿Cancelar esta reserva? Las plazas serán liberadas.')">
            ❌ Cancelar
          </a>
        <?php endif; ?>
        <?php if ($r['estado'] === 'completada'): ?>
          <a href="resena.php?reserva=<?= $r['id'] ?>"
             class="btn-xs"
             style="background:#fff3cd;color:#856404;padding:.3rem .7rem;border-radius:6px;font-size:.75rem;font-weight:600;text-decoration:none;">
            ⭐ Dejar reseña
          </a>
        <?php endif; ?>
      </div>

    </div>
    <?php endforeach; ?>
  <?php endif; ?>

<?php endif; ?>

</div><!-- /rv-wrap -->

<script>
// ── Calculadora de precio en tiempo real ─────────────────────────────
const precioBase = <?= (float)($ctrl->viaje['precio_base'] ?? 0) ?>;

function actualizarPrecio() {
  const select   = document.getElementById('salida-select');
  const adultos  = parseInt(document.getElementById('num-adultos')?.value  || 1);
  const ninos    = parseInt(document.getElementById('num-ninos')?.value    || 0);

  if (!select) return;

  const opt        = select.options[select.selectedIndex];
  const extra      = parseFloat(opt?.dataset?.precioExtra || 0);
  const precioPax  = precioBase + extra;
  const total      = precioPax * (adultos + ninos);

  document.getElementById('precio-base-label').textContent =
    precioPax.toLocaleString('es-ES') + '€';
  document.getElementById('viajeros-label').textContent = adultos + ninos;
  document.getElementById('precio-total').textContent =
    total.toLocaleString('es-ES') + '€';

  const lineaExtra = document.getElementById('linea-extra');
  if (extra > 0) {
    lineaExtra.style.display = 'flex';
    document.getElementById('precio-extra-label').textContent =
      '+' + extra.toLocaleString('es-ES') + '€';
  } else {
    lineaExtra.style.display = 'none';
  }
}

// Calcular al cargar si ya hay selección previa
document.addEventListener('DOMContentLoaded', actualizarPrecio);
</script>

</body>
</html>
