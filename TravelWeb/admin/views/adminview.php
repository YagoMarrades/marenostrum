<?php
// ============================================================
//  admin/views/adminview.php — Vista del panel de administración
//  TravelWeb/admin/views/adminview.php
// ============================================================
/* @var AdminController $ctrl */

$ctrl->flashMensaje(); // Recoger mensajes flash de redirección

$regimenOpc = ['AD'=>'Aloj. + desayuno','MP'=>'Media pensión',
                'PC'=>'Pensión completa','AI'=>'Todo incluido','SA'=>'Sin alojamiento'];
$estadosRes = ['pendiente','confirmada','pagada','cancelada','completada'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Admin — Mare Nostrum</title>
  <link rel="stylesheet" href="../css/styles.css">
  <style>
    /* ── Variables adicionales admin ── */
    :root {
      --admin-sidebar: #0f1e30;
      --admin-hover:   #1a2e4a;
      --admin-activo:  var(--coral);
      --admin-ancho:   240px;
    }

    /* ── Reset layout admin ── */
    body { display:flex; min-height:100vh; background:#f0f4f8; padding:0; }

    /* ── Sidebar ── */
    .admin-sidebar {
      width: var(--admin-ancho);
      background: var(--admin-sidebar);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
      position: fixed;
      top: 0; left: 0; bottom: 0;
      z-index: 50;
      overflow-y: auto;
    }
    .admin-brand {
      padding: 1.4rem 1.2rem;
      border-bottom: 1px solid rgba(255,255,255,.08);
    }
    .admin-brand .logo { gap:.5rem; }
    .admin-brand .logo-text { font-size:1.1rem; }
    .admin-badge {
      display:inline-block;
      background: var(--coral);
      color:#fff;
      font-size:.65rem;
      font-weight:700;
      letter-spacing:.06em;
      text-transform:uppercase;
      padding:.15rem .5rem;
      border-radius:4px;
      margin-top:.3rem;
    }
    .admin-nav { padding: 1rem 0; flex:1; }
    .admin-nav a {
      display: flex;
      align-items: center;
      gap: .7rem;
      padding: .7rem 1.2rem;
      color: rgba(255,255,255,.65);
      font-size: .88rem;
      font-weight: 500;
      transition: all .2s;
      border-left: 3px solid transparent;
    }
    .admin-nav a:hover { color:#fff; background: var(--admin-hover); }
    .admin-nav a.activo {
      color: #fff;
      background: var(--admin-hover);
      border-left-color: var(--coral);
    }
    .admin-nav .nav-icon { font-size:1.1rem; width:22px; text-align:center; }
    .admin-nav-sep {
      font-size:.7rem;
      font-weight:700;
      letter-spacing:.1em;
      text-transform:uppercase;
      color:rgba(255,255,255,.3);
      padding:.9rem 1.2rem .3rem;
    }
    .admin-sidebar-footer {
      padding: 1rem 1.2rem;
      border-top: 1px solid rgba(255,255,255,.08);
      font-size:.82rem;
      color:rgba(255,255,255,.45);
    }
    .admin-sidebar-footer strong { display:block; color:rgba(255,255,255,.8); margin-bottom:.2rem; }

    /* ── Main ── */
    .admin-main {
      margin-left: var(--admin-ancho);
      flex: 1;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* ── Topbar ── */
    .admin-topbar {
      background: #fff;
      border-bottom: 1px solid #e2e8f0;
      padding: .9rem 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      position: sticky;
      top:0;
      z-index:40;
    }
    .admin-topbar h1 { font-family: var(--fuente-titulo); font-size:1.3rem; color:var(--azul); }
    .topbar-acciones { display:flex; gap:.75rem; align-items:center; }

    /* ── Contenido ── */
    .admin-content { padding: 2rem; flex:1; }

    /* ── Alerta flash ── */
    .alerta {
      padding: .85rem 1.1rem;
      border-radius: 10px;
      margin-bottom: 1.5rem;
      font-size: .9rem;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: .6rem;
    }
    .alerta-exito { background:#d4edda; color:#1a5c2a; border:1px solid #a3d9b1; }
    .alerta-error { background:#fce8e6; color:#8a1a1a; border:1px solid #f5b4ae; }

    /* ── Dashboard stats ── */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
      gap: 1.25rem;
      margin-bottom: 2rem;
    }
    .stat-card {
      background: #fff;
      border-radius: 14px;
      padding: 1.4rem 1.2rem;
      box-shadow: 0 1px 8px rgba(0,0,0,.07);
      border-left: 4px solid var(--coral);
    }
    .stat-card.azul  { border-left-color: var(--azul); }
    .stat-card.verde { border-left-color: #2a8a4a; }
    .stat-card.dorado{ border-left-color: var(--dorado); }
    .stat-icono { font-size:1.6rem; margin-bottom:.5rem; }
    .stat-valor { font-family:var(--fuente-titulo); font-size:1.9rem; color:var(--azul); line-height:1; }
    .stat-label { font-size:.78rem; color:var(--gris); margin-top:.3rem; text-transform:uppercase; letter-spacing:.04em; }

    /* ── Tabla ── */
    .tabla-wrap {
      background:#fff;
      border-radius:14px;
      box-shadow:0 1px 8px rgba(0,0,0,.07);
      overflow:hidden;
    }
    .tabla-header {
      padding:1.1rem 1.5rem;
      border-bottom:1px solid #e2e8f0;
      display:flex;
      align-items:center;
      justify-content:space-between;
    }
    .tabla-header h2 { font-family:var(--fuente-titulo); font-size:1.1rem; color:var(--azul); }
    table { width:100%; border-collapse:collapse; }
    th {
      background:#f8fafc; padding:.7rem 1rem;
      text-align:left; font-size:.78rem;
      font-weight:700; letter-spacing:.04em;
      text-transform:uppercase; color:var(--gris);
      border-bottom:1px solid #e2e8f0;
    }
    td { padding:.75rem 1rem; font-size:.88rem; border-bottom:1px solid #f0f4f8; vertical-align:middle; }
    tr:last-child td { border-bottom:none; }
    tr:hover td { background:#fafafa; }

    /* ── Badges estado ── */
    .badge-estado {
      display:inline-block; padding:.2rem .65rem;
      border-radius:50px; font-size:.72rem; font-weight:700;
      letter-spacing:.03em; text-transform:uppercase;
    }
    .badge-activo    { background:#d4edda; color:#1a5c2a; }
    .badge-inactivo  { background:#fce8e6; color:#8a1a1a; }
    .badge-pagada    { background:#d4edda; color:#1a5c2a; }
    .badge-pendiente { background:#fff3cd; color:#856404; }
    .badge-confirmada{ background:#cce5ff; color:#004085; }
    .badge-cancelada { background:#fce8e6; color:#8a1a1a; }
    .badge-completada{ background:#e2e8f0; color:#444; }
    .badge-si   { background:#d4edda; color:#1a5c2a; }
    .badge-no   { background:#f0f4f8; color:#888; }

    /* ── Acciones tabla ── */
    .acciones { display:flex; gap:.4rem; flex-wrap:wrap; }
    .btn-xs {
      padding:.25rem .6rem; font-size:.75rem; border-radius:6px;
      border:none; cursor:pointer; font-weight:600;
      font-family:var(--fuente-cuerpo); transition:opacity .2s;
    }
    .btn-xs:hover { opacity:.8; }
    .btn-editar  { background:#e0f0ff; color:#1a4a8a; }
    .btn-borrar  { background:#fce8e6; color:#8a1a1a; }
    .btn-toggle  { background:#fff3cd; color:#856404; }
    .btn-verde   { background:#d4edda; color:#1a5c2a; }

    /* ── Formulario ── */
    .form-panel {
      background:#fff;
      border-radius:14px;
      box-shadow:0 1px 8px rgba(0,0,0,.07);
      padding:1.75rem 2rem;
      margin-bottom:2rem;
    }
    .form-panel h2 { font-family:var(--fuente-titulo); font-size:1.15rem; color:var(--azul); margin-bottom:1.25rem; }
    .form-grid {
      display:grid;
      grid-template-columns:repeat(auto-fill, minmax(220px, 1fr));
      gap:1rem;
    }
    .form-grid .span2 { grid-column: span 2; }
    .form-grid .span3 { grid-column: 1 / -1; }
    .campo-grupo label { font-size:.78rem; font-weight:700; letter-spacing:.04em; text-transform:uppercase; color:var(--gris); display:block; margin-bottom:.35rem; }
    .campo-grupo input,
    .campo-grupo select,
    .campo-grupo textarea {
      width:100%; padding:.6rem .85rem;
      border:1.5px solid #e2e8f0; border-radius:8px;
      font-family:var(--fuente-cuerpo); font-size:.92rem;
      color:var(--azul); background:#fff; outline:none;
      transition:border-color .2s;
    }
    .campo-grupo textarea { resize:vertical; min-height:80px; }
    .campo-grupo input:focus,
    .campo-grupo select:focus,
    .campo-grupo textarea:focus { border-color:var(--coral); }
    .checks-grupo { display:flex; flex-wrap:wrap; gap:1rem; margin-top:.5rem; }
    .check-item { display:flex; align-items:center; gap:.4rem; font-size:.88rem; cursor:pointer; }
    .check-item input { accent-color:var(--coral); width:16px; height:16px; }
    .form-acciones { display:flex; gap:.75rem; margin-top:1.5rem; }

    /* ── Select estado inline ── */
    .select-estado {
      padding:.25rem .5rem; border-radius:6px; font-size:.78rem;
      border:1px solid #e2e8f0; background:#f8fafc;
      font-family:var(--fuente-cuerpo); cursor:pointer;
    }

    @media (max-width:900px) {
      .admin-sidebar { transform:translateX(-100%); }
      .admin-main { margin-left:0; }
    }
  </style>
</head>
<body>

<!-- ════════════════════════════════════════
     SIDEBAR
════════════════════════════════════════ -->
<aside class="admin-sidebar">
  <div class="admin-brand">
    <div class="logo">
      <div class="logo-icon" style="width:32px;height:32px;font-size:1rem;">⚓</div>
      <span class="logo-text" style="color:#fff;font-size:1rem;">Mare <span>Nostrum</span></span>
    </div>
    <span class="admin-badge">Panel Admin</span>
  </div>

  <nav class="admin-nav">
    <a href="index.php?s=dashboard" class="<?= $ctrl->seccion==='dashboard'?'activo':'' ?>">
      <span class="nav-icon">📊</span> Dashboard
    </a>

    <div class="admin-nav-sep">Contenido</div>
    <a href="index.php?s=viajes" class="<?= $ctrl->seccion==='viajes'?'activo':'' ?>">
      <span class="nav-icon">✈️</span> Viajes
    </a>
    <a href="index.php?s=ofertas" class="<?= $ctrl->seccion==='ofertas'?'activo':'' ?>">
      <span class="nav-icon">🏷️</span> Ofertas
    </a>

    <div class="admin-nav-sep">Gestión</div>
    <a href="index.php?s=reservas" class="<?= $ctrl->seccion==='reservas'?'activo':'' ?>">
      <span class="nav-icon">📋</span> Reservas
    </a>
    <?php if ($_SESSION['es_admin'] ?? 0): ?>
    <a href="index.php?s=usuarios" class="<?= $ctrl->seccion==='usuarios'?'activo':'' ?>">
      <span class="nav-icon">👥</span> Usuarios
    </a>
    <?php endif; ?>

    <div class="admin-nav-sep">Acceso</div>
    <a href="../index.php" target="_blank">
      <span class="nav-icon">🌐</span> Ver web pública
    </a>
  </nav>

  <div class="admin-sidebar-footer">
    <strong><?= htmlspecialchars($_SESSION['nombre_usuario']) ?></strong>
    <?= ($_SESSION['es_admin'] ?? 0) ? 'Administrador' : 'Cliente' ?>
  </div>
</aside>


<!-- ════════════════════════════════════════
     MAIN
════════════════════════════════════════ -->
<div class="admin-main">

  <!-- Topbar -->
  <div class="admin-topbar">
    <h1>
      <?= match($ctrl->seccion) {
        'viajes'   => '✈️ Gestión de Viajes',
        'usuarios' => '👥 Gestión de Usuarios',
        'reservas' => '📋 Gestión de Reservas',
        'ofertas'  => '🏷️ Gestión de Ofertas',
        default    => '📊 Dashboard',
      } ?>
    </h1>
    <div class="topbar-acciones">
      <?php if ($ctrl->seccion === 'viajes'): ?>
        <a href="index.php?s=viajes&nuevo" class="btn btn-primary" style="padding:.45rem 1rem;font-size:.88rem;">+ Nuevo viaje</a>
      <?php elseif ($ctrl->seccion === 'ofertas'): ?>
        <a href="index.php?s=ofertas&nuevo" class="btn btn-primary" style="padding:.45rem 1rem;font-size:.88rem;">+ Nueva oferta</a>
      <?php endif; ?>
      <form method="POST" action="../index.php" style="margin:0;">
        <input type="hidden" name="accion" value="logout">
        <button type="submit" class="btn btn-outline" style="padding:.45rem 1rem;font-size:.88rem;border-color:var(--arena-dark);color:var(--azul);">Salir</button>
      </form>
    </div>
  </div>

  <!-- Contenido -->
  <div class="admin-content">

    <!-- Alerta flash -->
    <?php if ($ctrl->mensaje !== ''): ?>
      <div class="alerta alerta-<?= $ctrl->tipoMensaje ?>">
        <?= $ctrl->tipoMensaje === 'exito' ? '✅' : '⚠️' ?>
        <?= htmlspecialchars($ctrl->mensaje) ?>
      </div>
    <?php endif; ?>


    <!-- ════════════════════════════════════════
         DASHBOARD
    ════════════════════════════════════════ -->
    <?php if ($ctrl->seccion === 'dashboard'): ?>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icono">✈️</div>
        <div class="stat-valor"><?= $ctrl->stats['total_viajes'] ?></div>
        <div class="stat-label">Viajes totales</div>
      </div>
      <div class="stat-card azul">
        <div class="stat-icono">🟢</div>
        <div class="stat-valor"><?= $ctrl->stats['viajes_activos'] ?></div>
        <div class="stat-label">Viajes activos</div>
      </div>
      <div class="stat-card verde">
        <div class="stat-icono">👥</div>
        <div class="stat-valor"><?= $ctrl->stats['total_usuarios'] ?></div>
        <div class="stat-label">Clientes registrados</div>
      </div>
      <div class="stat-card">
        <div class="stat-icono">📋</div>
        <div class="stat-valor"><?= $ctrl->stats['total_reservas'] ?></div>
        <div class="stat-label">Reservas totales</div>
      </div>
      <div class="stat-card dorado">
        <div class="stat-icono">💶</div>
        <div class="stat-valor"><?= number_format($ctrl->stats['ingresos'], 0, ',', '.') ?>€</div>
        <div class="stat-label">Ingresos confirmados</div>
      </div>
      <div class="stat-card azul">
        <div class="stat-icono">🏷️</div>
        <div class="stat-valor"><?= $ctrl->stats['ofertas_activas'] ?></div>
        <div class="stat-label">Ofertas activas</div>
      </div>
    </div>

    <div class="tabla-wrap" style="padding:1.5rem 2rem;">
      <p style="color:var(--gris);font-size:.95rem;">
        Bienvenido al panel de administración de <strong>Mare Nostrum Viajes</strong>.
        Usa el menú lateral para gestionar viajes, reservas, usuarios y ofertas.
      </p>
    </div>


    <!-- ════════════════════════════════════════
         VIAJES
    ════════════════════════════════════════ -->
    <?php elseif ($ctrl->seccion === 'viajes'): ?>

      <?php if ($ctrl->accionForm !== ''): ?>
      <!-- Formulario crear/editar viaje -->
      <div class="form-panel">
        <h2><?= $ctrl->accionForm === 'editar' ? '✏️ Editar viaje' : '➕ Nuevo viaje' ?></h2>
        <form method="POST" action="index.php?s=viajes" enctype="multipart/form-data">
          <input type="hidden" name="accion" value="viaje_<?= $ctrl->accionForm ?>">
          <?php if ($ctrl->accionForm === 'editar'): ?>
            <input type="hidden" name="id" value="<?= (int)$ctrl->itemEditar['id'] ?>">
          <?php endif; ?>

          <div class="form-grid">
            <div class="campo-grupo span2">
              <label>Nombre del paquete *</label>
              <input type="text" name="nombre" required
                     value="<?= htmlspecialchars($ctrl->itemEditar['nombre'] ?? '') ?>">
            </div>

            <!-- Destino con botón para añadir uno nuevo -->
            <div class="campo-grupo">
              <label>Destino *
                <a href="index.php?s=viajes&<?= $ctrl->accionForm === 'editar' ? 'editar='.(int)$ctrl->itemEditar['id'].'&' : 'nuevo&' ?>nuevo_destino=1"
                   style="font-size:.72rem;color:var(--coral);margin-left:.5rem;font-weight:600;">
                  + Nuevo destino
                </a>
              </label>
              <select name="destino_id" required>
                <?php foreach ($ctrl->destinos as $dest): ?>
                  <option value="<?= $dest['id'] ?>"
                    <?= ($ctrl->itemEditar['destino_id'] ?? '') == $dest['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($dest['label']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="campo-grupo">
              <label>Categoría *</label>
              <select name="categoria_id" required>
                <?php foreach ($ctrl->categorias as $cat): ?>
                  <option value="<?= $cat['id'] ?>"
                    <?= ($ctrl->itemEditar['categoria_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['nombre']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Imagen -->
            <div class="campo-grupo span3">
              <label>Imagen del viaje
                <?php if (!empty($ctrl->itemEditar['imagen'])): ?>
                  <span style="font-size:.72rem;color:var(--gris);margin-left:.5rem;">
                    (actual: <?= htmlspecialchars(basename($ctrl->itemEditar['imagen'])) ?>)
                  </span>
                <?php endif; ?>
              </label>
              <?php if (!empty($ctrl->itemEditar['imagen'])): ?>
                <div style="margin-bottom:.6rem;">
                  <img src="<?= htmlspecialchars('/' . trim(str_replace(str_replace('\\','/',$_SERVER['DOCUMENT_ROOT']), '', str_replace('\\','/',dirname(dirname(__DIR__)))), '/') . '/' . $ctrl->itemEditar['imagen']) ?>"
                       alt="Imagen actual"
                       style="height:80px;border-radius:8px;object-fit:cover;">
                </div>
              <?php endif; ?>
              <input type="file" name="imagen_viaje" accept="image/jpeg,image/png,image/webp,image/gif"
                     style="padding:.4rem;background:#f8fafc;">
              <div style="font-size:.73rem;color:var(--gris);margin-top:.25rem;">
                JPG, PNG, WEBP o GIF · Máximo 5 MB
                <?= $ctrl->accionForm === 'editar' ? '· Deja vacío para mantener la imagen actual' : '' ?>
              </div>
            </div>
            <div class="campo-grupo span3">
              <label>Descripción corta</label>
              <input type="text" name="descripcion_corta" maxlength="200"
                     value="<?= htmlspecialchars($ctrl->itemEditar['descripcion_corta'] ?? '') ?>">
            </div>
            <div class="campo-grupo span3">
              <label>Descripción larga</label>
              <textarea name="descripcion_larga"><?= htmlspecialchars($ctrl->itemEditar['descripcion_larga'] ?? '') ?></textarea>
            </div>
            <div class="campo-grupo">
              <label>Precio base (€) *</label>
              <input type="number" name="precio_base" min="0" step="0.01" required
                     value="<?= $ctrl->itemEditar['precio_base'] ?? '' ?>">
            </div>
            <div class="campo-grupo">
              <label>Precio tachado (€)</label>
              <input type="number" name="precio_tachado" min="0" step="0.01"
                     value="<?= $ctrl->itemEditar['precio_tachado'] ?? '' ?>">
            </div>
            <div class="campo-grupo">
              <label>Duración (noches) *</label>
              <input type="number" name="duracion_noches" min="1" max="60" required
                     value="<?= $ctrl->itemEditar['duracion_noches'] ?? '7' ?>">
            </div>
            <div class="campo-grupo">
              <label>Régimen</label>
              <select name="regimen">
                <?php foreach ($regimenOpc as $k => $v): ?>
                  <option value="<?= $k ?>"
                    <?= ($ctrl->itemEditar['regimen'] ?? 'AD') === $k ? 'selected' : '' ?>>
                    <?= $v ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="campo-grupo">
              <label>Plazas totales</label>
              <input type="number" name="plazas_total" min="1"
                     value="<?= $ctrl->itemEditar['plazas_total'] ?? '20' ?>">
            </div>
            <div class="campo-grupo">
              <label>Plazas libres</label>
              <input type="number" name="plazas_libres" min="0"
                     value="<?= $ctrl->itemEditar['plazas_libres'] ?? '20' ?>">
            </div>
            <div class="campo-grupo">
              <label>Badge (etiqueta)</label>
              <input type="text" name="badge" maxlength="40"
                     value="<?= htmlspecialchars($ctrl->itemEditar['badge'] ?? '') ?>"
                     placeholder="Ej: Más vendido">
            </div>
            <div class="campo-grupo span3">
              <label>Opciones</label>
              <div class="checks-grupo">
                <label class="check-item">
                  <input type="checkbox" name="incluye_vuelo" value="1"
                    <?= ($ctrl->itemEditar['incluye_vuelo'] ?? 1) ? 'checked' : '' ?>>
                  Incluye vuelo
                </label>
                <label class="check-item">
                  <input type="checkbox" name="incluye_hotel" value="1"
                    <?= ($ctrl->itemEditar['incluye_hotel'] ?? 1) ? 'checked' : '' ?>>
                  Incluye hotel
                </label>
                <label class="check-item">
                  <input type="checkbox" name="incluye_traslado" value="1"
                    <?= ($ctrl->itemEditar['incluye_traslado'] ?? 1) ? 'checked' : '' ?>>
                  Incluye traslado
                </label>
                <label class="check-item">
                  <input type="checkbox" name="destacado" value="1"
                    <?= ($ctrl->itemEditar['destacado'] ?? 0) ? 'checked' : '' ?>>
                  ⭐ Destacado en portada
                </label>
                <label class="check-item">
                  <input type="checkbox" name="activo" value="1"
                    <?= ($ctrl->itemEditar['activo'] ?? 1) ? 'checked' : '' ?>>
                  ✅ Activo (visible)
                </label>
              </div>
            </div>
          </div>

          <div class="form-acciones">
            <button type="submit" class="btn btn-primary">
              <?= $ctrl->accionForm === 'editar' ? '💾 Guardar cambios' : '➕ Crear viaje' ?>
            </button>
            <a href="index.php?s=viajes" class="btn btn-outline"
               style="border-color:var(--arena-dark);color:var(--azul);">Cancelar</a>
          </div>
        </form>
      </div>

      <!-- ── Formulario inline: Nuevo destino ── -->
      <?php if ($ctrl->mostrarFormDestino): ?>
      <div class="form-panel" style="border:2px solid var(--coral);">
        <h2>🗺️ Añadir nuevo destino</h2>
        <p style="font-size:.85rem;color:var(--gris);margin-bottom:1.25rem;">
          Una vez creado, aparecerá en el selector de destinos del formulario de viaje.
        </p>
        <form method="POST" action="index.php?s=viajes" enctype="multipart/form-data">
          <input type="hidden" name="accion" value="destino_crear">
          <div class="form-grid">
            <div class="campo-grupo">
              <label>País *</label>
              <select name="d_pais_id" required>
                <option value="">— Selecciona país —</option>
                <?php foreach ($ctrl->paises as $p): ?>
                  <option value="<?= $p['id'] ?>">
                    <?= $p['emoji'] ?> <?= htmlspecialchars($p['nombre']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="campo-grupo">
              <label>Ciudad *</label>
              <input type="text" name="d_ciudad" placeholder="Nombre de la ciudad" required>
            </div>
            <div class="campo-grupo span2">
              <label>Descripción</label>
              <input type="text" name="d_descripcion" maxlength="250"
                     placeholder="Breve descripción del destino">
            </div>
            <div class="campo-grupo">
              <label>Emoji del destino</label>
              <input type="text" name="d_emoji" maxlength="8"
                     placeholder="🏝️" style="font-size:1.4rem;">
            </div>
            <div class="campo-grupo">
              <label>Color de fondo (hex)</label>
              <div style="display:flex;gap:.5rem;align-items:center;">
                <input type="color" name="d_color_hex" value="#1a6b8a"
                       style="width:50px;height:38px;padding:2px;border-radius:6px;border:1.5px solid var(--arena-dark);">
                <span style="font-size:.8rem;color:var(--gris);">Color de la tarjeta</span>
              </div>
            </div>
            <div class="campo-grupo span2">
              <label>Imagen del destino</label>
              <input type="file" name="d_imagen" accept="image/jpeg,image/png,image/webp"
                     style="padding:.4rem;background:#f8fafc;">
              <div style="font-size:.73rem;color:var(--gris);margin-top:.25rem;">
                JPG, PNG o WEBP · Máximo 5 MB (opcional)
              </div>
            </div>
          </div>
          <div class="form-acciones">
            <button type="submit" class="btn btn-primary">🗺️ Crear destino</button>
            <a href="index.php?s=viajes&<?= $ctrl->accionForm === 'editar' ? 'editar='.(int)($ctrl->itemEditar['id']??0) : 'nuevo' ?>"
               class="btn btn-outline" style="border-color:var(--arena-dark);color:var(--azul);">
              Cancelar
            </a>
          </div>
        </form>
      </div>
      <?php endif; ?>

      <?php endif; ?>

      <!-- Tabla de viajes -->
      <div class="tabla-wrap">
        <div class="tabla-header">
          <h2>Todos los viajes (<?= count($ctrl->viajes) ?>)</h2>
        </div>
        <div style="overflow-x:auto;">
        <table>
          <thead>
            <tr>
              <th>ID</th><th>Nombre</th><th>Destino</th><th>Categoría</th>
              <th>Precio</th><th>Noches</th><th>Plazas</th>
              <th>Destacado</th><th>Estado</th><th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($ctrl->viajes as $v): ?>
            <tr>
              <td><?= $v['id'] ?></td>
              <td style="max-width:180px;">
                <strong><?= htmlspecialchars($v['nombre']) ?></strong>
                <?php if ($v['badge']): ?>
                  <br><span style="font-size:.72rem;color:var(--coral);"><?= htmlspecialchars($v['badge']) ?></span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($v['ciudad']) ?>, <?= htmlspecialchars($v['pais']) ?></td>
              <td><?= htmlspecialchars($v['categoria']) ?></td>
              <td><strong><?= number_format($v['precio_base'], 0, ',', '.') ?>€</strong></td>
              <td><?= $v['duracion_noches'] ?>n</td>
              <td><?= $v['plazas_libres'] ?></td>
              <td>
                <span class="badge-estado <?= $v['destacado'] ? 'badge-activo' : 'badge-inactivo' ?>">
                  <?= $v['destacado'] ? '⭐ Sí' : 'No' ?>
                </span>
              </td>
              <td>
                <span class="badge-estado <?= $v['activo'] ? 'badge-activo' : 'badge-inactivo' ?>">
                  <?= $v['activo'] ? 'Activo' : 'Inactivo' ?>
                </span>
              </td>
              <td>
                <div class="acciones">
                  <a href="index.php?s=viajes&editar=<?= $v['id'] ?>" class="btn-xs btn-editar">✏️ Editar</a>
                  <form method="POST" style="margin:0;" onsubmit="return confirm('¿Alternar destacado?')">
                    <input type="hidden" name="accion" value="viaje_toggle_d">
                    <input type="hidden" name="id" value="<?= $v['id'] ?>">
                    <button type="submit" class="btn-xs btn-toggle">⭐</button>
                  </form>
                  <form method="POST" style="margin:0;" onsubmit="return confirm('¿Activar/desactivar?')">
                    <input type="hidden" name="accion" value="viaje_toggle_a">
                    <input type="hidden" name="id" value="<?= $v['id'] ?>">
                    <button type="submit" class="btn-xs btn-verde">🔄</button>
                  </form>
                  <form method="POST" style="margin:0;" onsubmit="return confirm('¿Eliminar este viaje? Esta acción no se puede deshacer.')">
                    <input type="hidden" name="accion" value="viaje_borrar">
                    <input type="hidden" name="id" value="<?= $v['id'] ?>">
                    <button type="submit" class="btn-xs btn-borrar">🗑️</button>
                  </form>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        </div>
      </div>


    <!-- ════════════════════════════════════════
         USUARIOS
    ════════════════════════════════════════ -->
    <?php elseif ($ctrl->seccion === 'usuarios' && ($ctrl->esAdmin || ($_SESSION['es_admin'] ?? 0))): ?>

      <?php if ($ctrl->accionForm === 'editar' && !empty($ctrl->itemEditar)): ?>
      <div class="form-panel">
        <h2>✏️ Editar usuario</h2>
        <form method="POST" action="index.php?s=usuarios">
          <input type="hidden" name="accion" value="usuario_editar">
          <input type="hidden" name="id" value="<?= (int)$ctrl->itemEditar['id'] ?>">
          <div class="form-grid">
            <div class="campo-grupo">
              <label>Nombre *</label>
              <input type="text" name="nombre" required
                     value="<?= htmlspecialchars($ctrl->itemEditar['nombre']) ?>">
            </div>
            <div class="campo-grupo">
              <label>Email *</label>
              <input type="email" name="email" required
                     value="<?= htmlspecialchars($ctrl->itemEditar['email']) ?>">
            </div>
          </div>
          <div class="form-acciones">
            <button type="submit" class="btn btn-primary">💾 Guardar cambios</button>
            <a href="index.php?s=usuarios" class="btn btn-outline"
               style="border-color:var(--arena-dark);color:var(--azul);">Cancelar</a>
          </div>
        </form>
      </div>
      <?php endif; ?>

      <div class="tabla-wrap">
        <div class="tabla-header">
          <h2>Usuarios registrados (<?= count($ctrl->usuarios) ?>)</h2>
        </div>
        <div style="overflow-x:auto;">
        <table>
          <thead>
            <tr>
              <th>ID</th><th>Nombre</th><th>Email</th>
              <th>Tipo</th><th>Último acceso</th><th>Registro</th><th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($ctrl->usuarios as $u): ?>
            <tr>
              <td><?= $u['id'] ?></td>
              <td><strong><?= htmlspecialchars($u['nombre']) ?></strong></td>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td>
                <span class="badge-estado <?= $u['es_admin'] ? 'badge-confirmada' : 'badge-completada' ?>">
                  <?= $u['es_admin'] ? '🔑 Admin' : '👤 Cliente' ?>
                </span>
              </td>
              <td style="font-size:.78rem;color:var(--gris);">
                <?= $u['ultimo_login'] ? date('d/m/Y H:i', strtotime($u['ultimo_login'])) : '—' ?>
              </td>
              <td style="font-size:.78rem;color:var(--gris);">
                <?= date('d/m/Y', strtotime($u['created_at'])) ?>
              </td>
              <td>
                <div class="acciones">
                  <a href="index.php?s=usuarios&editar=<?= $u['id'] ?>" class="btn-xs btn-editar">✏️</a>
                  <?php if ($u['id'] != $_SESSION['usuario_id'] && !$u['es_admin']): ?>
                  <form method="POST" style="margin:0;" onsubmit="return confirm('¿Eliminar usuario?')">
                    <input type="hidden" name="accion" value="usuario_borrar">
                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                    <button type="submit" class="btn-xs btn-borrar">🗑️</button>
                  </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        </div>
      </div>


    <!-- ════════════════════════════════════════
         RESERVAS
    ════════════════════════════════════════ -->
    <?php elseif ($ctrl->seccion === 'reservas'): ?>

      <div class="tabla-wrap">
        <div class="tabla-header">
          <h2>Todas las reservas (<?= count($ctrl->reservas) ?>)</h2>
        </div>
        <div style="overflow-x:auto;">
        <table>
          <thead>
            <tr>
              <th>Localizador</th><th>Cliente</th><th>Viaje</th><th>Destino</th>
              <th>Salida</th><th>Pax</th><th>Total</th><th>Estado</th><th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($ctrl->reservas as $r): ?>
            <tr>
              <td><strong style="font-family:monospace;font-size:.82rem;"><?= htmlspecialchars($r['localizador']) ?></strong></td>
              <td>
                <?= htmlspecialchars($r['cliente_nombre']) ?><br>
                <span style="font-size:.75rem;color:var(--gris);"><?= htmlspecialchars($r['cliente_email']) ?></span>
              </td>
              <td style="max-width:140px;font-size:.83rem;"><?= htmlspecialchars($r['viaje_nombre']) ?></td>
              <td><?= htmlspecialchars($r['ciudad']) ?></td>
              <td style="font-size:.82rem;white-space:nowrap;">
                <?= date('d/m/Y', strtotime($r['fecha_salida'])) ?>
              </td>
              <td><?= $r['num_adultos'] ?>A + <?= $r['num_ninos'] ?>N</td>
              <td><strong><?= number_format($r['precio_total'], 0, ',', '.') ?>€</strong></td>
              <td>
                <form method="POST" style="margin:0;">
                  <input type="hidden" name="accion" value="reserva_estado">
                  <input type="hidden" name="id" value="<?= $r['reserva_id'] ?>">
                  <select name="estado" class="select-estado" onchange="this.form.submit()">
                    <?php foreach ($estadosRes as $est): ?>
                      <option value="<?= $est ?>" <?= $r['reserva_estado'] === $est ? 'selected' : '' ?>>
                        <?= ucfirst($est) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </form>
              </td>
              <td>
                <form method="POST" style="margin:0;" onsubmit="return confirm('¿Eliminar reserva?')">
                  <input type="hidden" name="accion" value="reserva_borrar">
                  <input type="hidden" name="id" value="<?= $r['reserva_id'] ?>">
                  <button type="submit" class="btn-xs btn-borrar">🗑️</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        </div>
      </div>


    <!-- ════════════════════════════════════════
         OFERTAS
    ════════════════════════════════════════ -->
    <?php elseif ($ctrl->seccion === 'ofertas'): ?>

      <?php if ($ctrl->accionForm === 'nuevo'): ?>
      <div class="form-panel">
        <h2>➕ Nueva oferta</h2>
        <form method="POST" action="index.php?s=ofertas">
          <input type="hidden" name="accion" value="oferta_crear">
          <div class="form-grid">
            <div class="campo-grupo span2">
              <label>Descripción *</label>
              <input type="text" name="descripcion" required maxlength="200">
            </div>
            <div class="campo-grupo">
              <label>Código cupón</label>
              <input type="text" name="codigo" maxlength="20" placeholder="Ej: VERANO25">
            </div>
            <div class="campo-grupo">
              <label>Viaje (vacío = todos)</label>
              <select name="viaje_id">
                <option value="">— Todos los viajes —</option>
                <?php foreach ($ctrl->viajesSimple as $vj): ?>
                  <option value="<?= $vj['id'] ?>"><?= htmlspecialchars($vj['nombre']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="campo-grupo">
              <label>Descuento % (o vacío)</label>
              <input type="number" name="descuento_pct" min="0" max="100" step="0.01">
            </div>
            <div class="campo-grupo">
              <label>Descuento € fijo (o vacío)</label>
              <input type="number" name="descuento_eur" min="0" step="0.01">
            </div>
            <div class="campo-grupo">
              <label>Fecha inicio *</label>
              <input type="date" name="fecha_inicio" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="campo-grupo">
              <label>Fecha fin *</label>
              <input type="date" name="fecha_fin" required>
            </div>
            <div class="campo-grupo" style="display:flex;align-items:center;padding-top:1.5rem;">
              <label class="check-item">
                <input type="checkbox" name="activa" value="1" checked> Activa
              </label>
            </div>
          </div>
          <div class="form-acciones">
            <button type="submit" class="btn btn-primary">➕ Crear oferta</button>
            <a href="index.php?s=ofertas" class="btn btn-outline"
               style="border-color:var(--arena-dark);color:var(--azul);">Cancelar</a>
          </div>
        </form>
      </div>
      <?php endif; ?>

      <div class="tabla-wrap">
        <div class="tabla-header">
          <h2>Ofertas y promociones (<?= count($ctrl->ofertas) ?>)</h2>
        </div>
        <div style="overflow-x:auto;">
        <table>
          <thead>
            <tr>
              <th>ID</th><th>Código</th><th>Descripción</th><th>Viaje</th>
              <th>Descuento</th><th>Vigencia</th><th>Activa</th><th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($ctrl->ofertas as $o): ?>
            <tr>
              <td><?= $o['id'] ?></td>
              <td><code><?= $o['codigo'] ? htmlspecialchars($o['codigo']) : '—' ?></code></td>
              <td style="max-width:200px;"><?= htmlspecialchars($o['descripcion']) ?></td>
              <td style="font-size:.82rem;"><?= $o['viaje_nombre'] ? htmlspecialchars($o['viaje_nombre']) : 'Todos' ?></td>
              <td>
                <?php if ($o['descuento_pct']): ?>
                  <strong><?= $o['descuento_pct'] ?>%</strong>
                <?php elseif ($o['descuento_eur']): ?>
                  <strong><?= number_format($o['descuento_eur'], 0) ?>€</strong>
                <?php endif; ?>
              </td>
              <td style="font-size:.78rem;white-space:nowrap;">
                <?= date('d/m/Y', strtotime($o['fecha_inicio'])) ?> →
                <?= date('d/m/Y', strtotime($o['fecha_fin'])) ?>
              </td>
              <td>
                <span class="badge-estado <?= $o['activa'] ? 'badge-activo' : 'badge-inactivo' ?>">
                  <?= $o['activa'] ? 'Activa' : 'Inactiva' ?>
                </span>
              </td>
              <td>
                <div class="acciones">
                  <form method="POST" style="margin:0;">
                    <input type="hidden" name="accion" value="oferta_toggle">
                    <input type="hidden" name="id" value="<?= $o['id'] ?>">
                    <button type="submit" class="btn-xs btn-toggle">🔄</button>
                  </form>
                  <form method="POST" style="margin:0;" onsubmit="return confirm('¿Eliminar oferta?')">
                    <input type="hidden" name="accion" value="oferta_borrar">
                    <input type="hidden" name="id" value="<?= $o['id'] ?>">
                    <button type="submit" class="btn-xs btn-borrar">🗑️</button>
                  </form>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        </div>
      </div>

    <?php endif; ?>

  </div><!-- /admin-content -->
</div><!-- /admin-main -->

</body>
</html>