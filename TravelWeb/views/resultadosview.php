<?php
// ============================================================
//  views/resultadosview.php — Vista de resultados de búsqueda
//  TravelWeb/views/resultadosview.php
// ============================================================
/* @var ResultadosController $ctrl */

if (!function_exists('imgUrl')) {
    function imgUrl(string $ruta): string {
        $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
        $proyDir = str_replace('\\', '/', dirname(__DIR__));
        $base    = '/' . trim(str_replace($docRoot, '', $proyDir), '/');
        return $base . '/' . ltrim($ruta, '/');
    }
}

$regimenLabel = [
    'AD' => 'Aloj. + desayuno',
    'MP' => 'Media pensión',
    'PC' => 'Pensión completa',
    'AI' => 'Todo incluido',
    'SA' => 'Sin alojamiento',
];
$estadoSalidaClase = [
    'disponible'   => 'badge-disponible',
    'pocas_plazas' => 'badge-pocas',
    'agotado'      => 'badge-agotado',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resultados de búsqueda — Mare Nostrum</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    /* ── Estilos exclusivos de esta página ── */
    .res-header {
      background: linear-gradient(135deg, var(--azul) 0%, var(--azul-med) 100%);
      padding: 2.5rem 2rem 1.5rem;
    }
    .res-header-inner {
      max-width: 1100px;
      margin: 0 auto;
    }
    .res-header .logo-wrap {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    .res-header h1 {
      font-family: var(--fuente-titulo);
      color: var(--blanco);
      font-size: 1.6rem;
      margin-bottom: .3rem;
    }
    .res-header .subtitulo {
      color: rgba(255,255,255,.7);
      font-size: .92rem;
    }

    /* Buscador compacto dentro de la página de resultados */
    .buscador-compact {
      background: rgba(255,255,255,.1);
      border-radius: 12px;
      padding: 1rem 1.25rem;
      display: flex;
      gap: .75rem;
      flex-wrap: wrap;
      align-items: flex-end;
      margin-top: 1.25rem;
      backdrop-filter: blur(4px);
    }
    .buscador-compact .buscador-campo { flex: 1; min-width: 140px; }
    .buscador-compact label {
      display: block;
      font-size: .72rem;
      font-weight: 600;
      letter-spacing: .05em;
      text-transform: uppercase;
      color: rgba(255,255,255,.7);
      margin-bottom: .3rem;
    }
    .buscador-compact input,
    .buscador-compact select {
      width: 100%;
      padding: .55rem .8rem;
      border: 1.5px solid rgba(255,255,255,.25);
      border-radius: 8px;
      font-family: var(--fuente-cuerpo);
      font-size: .9rem;
      background: rgba(255,255,255,.12);
      color: var(--blanco);
      outline: none;
      transition: border-color .2s;
    }
    .buscador-compact input::placeholder { color: rgba(255,255,255,.45); }
    .buscador-compact input:focus,
    .buscador-compact select:focus { border-color: var(--dorado); }
    .buscador-compact select option { background: var(--azul); color: #fff; }

    /* ── Cuerpo de resultados ── */
    .res-body {
      max-width: 1100px;
      margin: 2rem auto;
      padding: 0 1.5rem 4rem;
    }

    .res-meta {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
      gap: .75rem;
    }
    .res-meta h2 {
      font-family: var(--fuente-titulo);
      font-size: 1.25rem;
      color: var(--azul);
    }
    .res-meta h2 span { color: var(--coral); }
    .res-meta .volver {
      font-size: .85rem;
      font-weight: 600;
      color: var(--coral);
    }
    .res-meta .volver:hover { opacity: .75; }

    /* ── Tarjeta resultado (horizontal) ── */
    .resultado-card {
      background: var(--blanco);
      border-radius: 16px;
      box-shadow: 0 2px 16px rgba(26,46,74,.1);
      overflow: hidden;
      display: grid;
      grid-template-columns: 200px 1fr auto;
      margin-bottom: 1.25rem;
      transition: transform .25s, box-shadow .25s;
    }
    .resultado-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 30px rgba(26,46,74,.15);
    }

    /* Imagen / emoji placeholder */
    .rc-img {
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 4rem;
      min-height: 160px;
      position: relative;
    }
    .rc-badge {
      position: absolute;
      top: .6rem; left: .6rem;
      background: var(--dorado);
      color: var(--azul);
      font-size: .65rem;
      font-weight: 700;
      letter-spacing: .06em;
      text-transform: uppercase;
      padding: .2rem .55rem;
      border-radius: 50px;
    }

    /* Info central */
    .rc-info { padding: 1.25rem 1.5rem; }
    .rc-info h3 {
      font-family: var(--fuente-titulo);
      font-size: 1.2rem;
      color: var(--azul);
      margin-bottom: .3rem;
    }
    .rc-destino {
      font-size: .85rem;
      color: var(--gris);
      margin-bottom: .6rem;
    }
    .rc-destino strong { color: var(--azul); }
    .rc-descripcion {
      font-size: .88rem;
      color: var(--gris);
      line-height: 1.6;
      margin-bottom: .85rem;
    }

    /* Tags incluye + régimen */
    .rc-tags { display: flex; flex-wrap: wrap; gap: .4rem; margin-bottom: .85rem; }
    .rc-tag {
      display: inline-flex;
      align-items: center;
      gap: .25rem;
      background: var(--arena);
      color: var(--azul-med);
      font-size: .72rem;
      font-weight: 600;
      padding: .2rem .6rem;
      border-radius: 50px;
    }

    /* Salidas disponibles */
    .rc-salidas { display: flex; flex-wrap: wrap; gap: .5rem; }
    .salida-item {
      background: #f0f6ff;
      border: 1px solid #c8deff;
      border-radius: 8px;
      padding: .3rem .7rem;
      font-size: .75rem;
      color: var(--azul);
    }
    .salida-item.pocas { background: #fff8e6; border-color: #ffd97d; }
    .salida-item.agotado { background: #fce8e6; border-color: #f5b4ae; color: #8a1a1a; }
    .salida-item strong { display: block; font-size: .8rem; }

    /* Panel derecho precio + botón */
    .rc-precio-panel {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      justify-content: center;
      padding: 1.25rem 1.5rem;
      border-left: 1px solid var(--arena-dark);
      min-width: 170px;
      gap: .5rem;
    }
    .rc-precio-tachado {
      font-size: .82rem;
      color: var(--gris);
      text-decoration: line-through;
    }
    .rc-precio {
      font-family: var(--fuente-titulo);
      font-size: 1.75rem;
      color: var(--coral);
      line-height: 1;
    }
    .rc-precio small {
      font-family: var(--fuente-cuerpo);
      font-size: .72rem;
      color: var(--gris);
      font-weight: 400;
    }
    .rc-noches {
      font-size: .8rem;
      color: var(--gris);
    }
    .rc-rating { color: var(--dorado); font-size: .88rem; }

    /* Estado sin resultados */
    .sin-resultados {
      text-align: center;
      padding: 4rem 2rem;
      background: var(--blanco);
      border-radius: 16px;
      box-shadow: 0 2px 16px rgba(26,46,74,.07);
    }
    .sin-resultados .emoji { font-size: 3.5rem; margin-bottom: 1rem; }
    .sin-resultados h3 {
      font-family: var(--fuente-titulo);
      font-size: 1.4rem;
      color: var(--azul);
      margin-bottom: .5rem;
    }
    .sin-resultados p { color: var(--gris); font-size: .95rem; margin-bottom: 1.5rem; }

    /* Estado inicial (sin buscar) */
    .estado-inicial {
      text-align: center;
      padding: 4rem 2rem;
    }
    .estado-inicial .emoji { font-size: 4rem; margin-bottom: 1rem; }
    .estado-inicial h3 {
      font-family: var(--fuente-titulo);
      font-size: 1.5rem;
      color: var(--azul);
      margin-bottom: .5rem;
    }
    .estado-inicial p { color: var(--gris); font-size: .95rem; }

    @media (max-width: 768px) {
      .resultado-card { grid-template-columns: 1fr; }
      .rc-img { min-height: 120px; }
      .rc-precio-panel { border-left: none; border-top: 1px solid var(--arena-dark); flex-direction: row; flex-wrap: wrap; align-items: center; justify-content: space-between; }
      .buscador-compact { gap: .5rem; }
    }
  </style>
</head>
<body>

<!-- HEADER con buscador integrado -->
<div class="res-header">
  <div class="res-header-inner">

    <!-- Logo + volver -->
    <div class="logo-wrap">
      <a href="index.php" class="logo">
        <div class="logo-icon">⚓</div>
        <span class="logo-text" style="color:#fff;">Mare <span>Nostrum</span></span>
      </a>
      <span style="color:rgba(255,255,255,.4);font-size:1.2rem;">/</span>
      <span style="color:rgba(255,255,255,.7);font-size:.9rem;">Resultados de búsqueda</span>
    </div>

    <?php if ($ctrl->buscado): ?>
      <h1>
        <?php if ($ctrl->total > 0): ?>
          <?= $ctrl->total ?> viaje<?= $ctrl->total !== 1 ? 's' : '' ?> encontrado<?= $ctrl->total !== 1 ? 's' : '' ?>
        <?php else: ?>
          Sin resultados
        <?php endif; ?>
      </h1>
      <p class="subtitulo">Búsqueda: <?= $ctrl->etiquetaBusqueda() ?></p>
    <?php else: ?>
      <h1>Encuentra tu viaje perfecto</h1>
      <p class="subtitulo">Usa el buscador para filtrar por destino, fechas y tipo de viaje</p>
    <?php endif; ?>

    <!-- Buscador compacto (pre-relleno con la búsqueda actual) -->
    <form action="resultados.php" method="GET" class="buscador-compact">
      <div class="buscador-campo">
        <label>🌍 Destino</label>
        <input type="text" name="destino"
               placeholder="Ciudad, país o viaje..."
               value="<?= htmlspecialchars($ctrl->destino) ?>">
      </div>
      <div class="buscador-campo">
        <label>📅 Salida</label>
        <input type="date" name="salida"
               min="<?= date('Y-m-d') ?>"
               value="<?= htmlspecialchars($ctrl->salida) ?>">
      </div>
      <div class="buscador-campo">
        <label>📅 Vuelta</label>
        <input type="date" name="vuelta"
               min="<?= date('Y-m-d') ?>"
               value="<?= htmlspecialchars($ctrl->vuelta) ?>">
      </div>
      <div class="buscador-campo">
        <label>🗂 Tipo de viaje</label>
        <select name="categoria">
          <option value="">Cualquier tipo</option>
          <?php foreach ($ctrl->categorias as $cat): ?>
            <option value="<?= htmlspecialchars($cat) ?>"
              <?= $ctrl->categoria === $cat ? 'selected' : '' ?>>
              <?= htmlspecialchars($cat) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="buscador-campo" style="flex:0;">
        <label>&nbsp;</label>
        <button type="submit" class="btn btn-primary" style="padding:.55rem 1.25rem;white-space:nowrap;">
          🔍 Buscar
        </button>
      </div>
    </form>

  </div>
</div>


<!-- RESULTADOS -->
<div class="res-body">

  <?php if (!$ctrl->buscado): ?>
    <!-- Estado inicial: el usuario llegó sin parámetros -->
    <div class="estado-inicial">
      <div class="emoji">🌍</div>
      <h3>¿A dónde quieres ir?</h3>
      <p>Introduce un destino, selecciona tus fechas o elige un tipo de viaje<br>para encontrar el paquete perfecto.</p>
    </div>

  <?php elseif ($ctrl->total === 0): ?>
    <!-- Sin resultados -->
    <div class="sin-resultados">
      <div class="emoji">😕</div>
      <h3>No encontramos viajes con esos filtros</h3>
      <p>Prueba con otro destino, amplía el rango de fechas o cambia el tipo de viaje.</p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <a href="resultados.php" class="btn btn-outline"
           style="border-color:var(--arena-dark);color:var(--azul);">
          🔄 Limpiar filtros
        </a>
        <a href="index.php" class="btn btn-primary">← Volver al inicio</a>
      </div>
    </div>

  <?php else: ?>
    <!-- Cabecera de resultados -->
    <div class="res-meta">
      <h2>
        <span><?= $ctrl->total ?></span>
        viaje<?= $ctrl->total !== 1 ? 's' : '' ?> encontrado<?= $ctrl->total !== 1 ? 's' : '' ?>
      </h2>
      <div style="display:flex;gap:.75rem;align-items:center;">
        <a href="resultados.php" class="volver">✕ Limpiar filtros</a>
        <a href="index.php" class="volver">← Inicio</a>
      </div>
    </div>

    <!-- Lista de tarjetas -->
    <?php foreach ($ctrl->resultados as $v):
        $salidasViaje = $ctrl->salidas[$v['id']] ?? [];
    ?>
    <article class="resultado-card">

      <!-- Imagen / emoji -->
      <div class="rc-img" style="background:<?= htmlspecialchars($v['color']) ?>22;">
        <?php if (!empty($v['imagen'])): ?>
          <img src="<?= htmlspecialchars(imgUrl($v['imagen'])) ?>"
               alt="<?= htmlspecialchars($v['nombre']) ?>"
               style="width:100%;height:100%;object-fit:cover;">
        <?php else: ?>
          <?= $v['emoji'] ?>
        <?php endif; ?>
        <?php if (!empty($v['badge'])): ?>
          <span class="rc-badge"><?= htmlspecialchars($v['badge']) ?></span>
        <?php endif; ?>
      </div>

      <!-- Info -->
      <div class="rc-info">
        <h3><?= htmlspecialchars($v['nombre']) ?></h3>
        <p class="rc-destino">
          📍 <strong><?= htmlspecialchars($v['ciudad']) ?></strong>,
          <?= htmlspecialchars($v['pais']) ?>
          &nbsp;·&nbsp;
          <?= $v['categoria_icono'] ?> <?= htmlspecialchars($v['categoria']) ?>
        </p>

        <?php if ($v['descripcion_corta']): ?>
          <p class="rc-descripcion"><?= htmlspecialchars($v['descripcion_corta']) ?></p>
        <?php endif; ?>

        <!-- Tags incluye + régimen -->
        <div class="rc-tags">
          <?php if ($v['incluye_vuelo']):   ?><span class="rc-tag">✈️ Vuelo</span><?php endif; ?>
          <?php if ($v['incluye_hotel']):   ?><span class="rc-tag">🏨 Hotel</span><?php endif; ?>
          <?php if ($v['incluye_traslado']): ?><span class="rc-tag">🚌 Traslado</span><?php endif; ?>
          <span class="rc-tag">🍽️ <?= $regimenLabel[$v['regimen']] ?? $v['regimen'] ?></span>
          <?php if ($v['plazas_libres'] > 0 && $v['plazas_libres'] <= 5): ?>
            <span class="rc-tag" style="background:#fff3cd;color:#856404;">
              ⚠️ Solo <?= $v['plazas_libres'] ?> plaza<?= $v['plazas_libres'] !== 1 ? 's' : '' ?>
            </span>
          <?php endif; ?>
        </div>

        <!-- Próximas salidas -->
        <?php if (!empty($salidasViaje)): ?>
          <div class="rc-salidas">
            <?php foreach ($salidasViaje as $s):
                $clase = match($s['estado']) {
                    'pocas_plazas' => 'pocas',
                    'agotado'      => 'agotado',
                    default        => '',
                };
                $precioExtra = (float)$s['precio_extra'] > 0
                    ? ' (+' . number_format($s['precio_extra'], 0, ',', '.') . '€)'
                    : '';
            ?>
            <div class="salida-item <?= $clase ?>">
              <strong>
                <?= date('d/m/Y', strtotime($s['fecha_salida'])) ?>
                → <?= date('d/m/Y', strtotime($s['fecha_vuelta'])) ?>
              </strong>
              <?= $s['plazas_libres'] ?> plazas<?= $precioExtra ?>
            </div>
            <?php endforeach; ?>
          </div>
        <?php elseif ($ctrl->salida !== '' || $ctrl->vuelta !== ''): ?>
          <p style="font-size:.8rem;color:var(--gris);margin-top:.5rem;">
            ℹ️ Sin salidas disponibles en las fechas indicadas
          </p>
        <?php endif; ?>
      </div>

      <!-- Panel precio + acción -->
      <div class="rc-precio-panel">
        <div class="rc-rating"><?= ResultadosController::estrellas((int)$v['rating']) ?></div>
        <?php if (!empty($v['precio_tachado'])): ?>
          <div class="rc-precio-tachado">
            <?= number_format($v['precio_tachado'], 0, ',', '.') ?>€
          </div>
        <?php endif; ?>
        <div class="rc-precio">
          <?= number_format($v['precio_base'], 0, ',', '.') ?>€
          <small>/ persona</small>
        </div>
        <div class="rc-noches">⏱ <?= $v['duracion_noches'] ?> noches</div>
        <?php if (isset($_SESSION['usuario'])): ?>
          <a href="reservar.php?viaje=<?= $v['id'] ?>"
             class="btn btn-primary" style="width:100%;margin-top:.5rem;padding:.55rem;text-align:center;">
            Reservar
          </a>
        <?php else: ?>
          <a href="login.php"
             class="btn btn-primary" style="width:100%;margin-top:.5rem;padding:.55rem;text-align:center;">
            Iniciar sesión para reservar
          </a>
        <?php endif; ?>
        <a href="index.php" style="font-size:.75rem;color:var(--gris);text-align:center;">
          Ver detalles
        </a>
      </div>

    </article>
    <?php endforeach; ?>

  <?php endif; ?>

</div><!-- /res-body -->

</body>
</html>