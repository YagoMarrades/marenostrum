<?php
// ============================================================
//  views/authview.php — Vista de Login / Registro
//  TravelWeb/views/authview.php
// ============================================================
/* @var AuthController $ctrl */
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acceder — Mare Nostrum Viajes</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    /* ── Fondo ── */
    body {
      min-height: 100vh;
      background: linear-gradient(135deg, var(--azul) 0%, #0d1b2e 60%, #1e3a5f 100%);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
    }

    /* ── Logo superior ── */
    .auth-logo {
      text-align: center;
      margin-bottom: 1.75rem;
    }
    .auth-logo .logo { justify-content: center; gap: .7rem; }
    .auth-logo .logo-text { font-size: 1.5rem; color: var(--blanco); }
    .auth-logo p { color: rgba(255,255,255,.5); font-size: .88rem; margin-top: .4rem; }

    /* ── Caja centrada ── */
    .auth-box {
      width: 100%;
      max-width: 440px;
      background: var(--blanco);
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0,0,0,.4);
      overflow: hidden;
    }

    /* ── Pestañas ── */
    .auth-tabs {
      display: grid;
      grid-template-columns: 1fr 1fr;
    }
    .auth-tab {
      padding: 1rem;
      text-align: center;
      font-size: .9rem;
      font-weight: 600;
      color: var(--gris);
      cursor: pointer;
      background: var(--arena);
      border: none;
      border-bottom: 3px solid var(--arena-dark);
      font-family: var(--fuente-cuerpo);
      transition: all .2s;
    }
    .auth-tab:hover { color: var(--azul); background: var(--arena-dark); }
    .auth-tab.activa {
      color: var(--azul);
      background: var(--blanco);
      border-bottom-color: var(--coral);
    }

    /* ── Panel (formulario) ── */
    .auth-panel { padding: 2rem; display: none; }
    .auth-panel.visible { display: block; }

    .auth-panel h2 {
      font-family: var(--fuente-titulo);
      font-size: 1.25rem;
      color: var(--azul);
      margin-bottom: .25rem;
    }
    .auth-panel .subtitulo {
      font-size: .84rem;
      color: var(--gris);
      margin-bottom: 1.5rem;
    }

    /* ── Alerta ── */
    .alerta {
      padding: .75rem 1rem;
      border-radius: 8px;
      margin-bottom: 1.2rem;
      font-size: .88rem;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: .5rem;
    }
    .alerta-error { background: #fce8e6; color: #8a1a1a; border: 1px solid #f5b4ae; }
    .alerta-exito { background: #d4edda; color: #1a5c2a; border: 1px solid #a3d9b1; }

    /* ── Campos ── */
    .campo-grupo { margin-bottom: 1rem; }
    .campo-grupo label {
      display: block;
      font-size: .77rem;
      font-weight: 700;
      letter-spacing: .05em;
      text-transform: uppercase;
      color: var(--gris);
      margin-bottom: .35rem;
    }
    .campo-grupo input {
      width: 100%;
      padding: .68rem .95rem;
      border: 1.5px solid var(--arena-dark);
      border-radius: 10px;
      font-family: var(--fuente-cuerpo);
      font-size: .95rem;
      color: var(--azul);
      background: var(--arena);
      outline: none;
      transition: border-color .2s, box-shadow .2s, background .2s;
    }
    .campo-grupo input:focus {
      border-color: var(--coral);
      box-shadow: 0 0 0 3px rgba(232,115,90,.12);
      background: #fff;
    }
    .campo-grupo input.campo-invalido {
      border-color: var(--coral) !important;
    }
    .campo-error-msg {
      font-size: .75rem;
      color: var(--coral-dark);
      margin-top: .3rem;
      display: flex;
      align-items: center;
      gap: .25rem;
    }

    /* ── Barra fortaleza contraseña ── */
    .pass-barra-wrap {
      height: 4px;
      background: var(--arena-dark);
      border-radius: 2px;
      margin-top: .4rem;
      overflow: hidden;
    }
    .pass-barra {
      height: 100%;
      width: 0;
      border-radius: 2px;
      transition: width .3s ease, background .3s ease;
    }
    .pass-hint { font-size: .72rem; color: var(--gris); margin-top: .25rem; }

    /* ── Opciones login ── */
    .login-opciones {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: .8rem;
      margin-bottom: 1.1rem;
    }
    .recuerdame { display: flex; align-items: center; gap: .4rem; color: var(--gris); cursor: pointer; }
    .recuerdame input { accent-color: var(--coral); }
    .olvide { color: var(--coral); font-weight: 500; }
    .olvide:hover { text-decoration: underline; }

    /* ── Divisor social ── */
    .divisor {
      display: flex;
      align-items: center;
      gap: .75rem;
      margin: 1rem 0;
      font-size: .78rem;
      color: var(--gris);
    }
    .divisor::before, .divisor::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--arena-dark);
    }

    /* ── Botones sociales ── */
    .btn-social {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: .5rem;
      width: 100%;
      padding: .62rem;
      border: 1.5px solid var(--arena-dark);
      border-radius: 10px;
      font-family: var(--fuente-cuerpo);
      font-size: .88rem;
      color: var(--azul);
      background: #fff;
      cursor: pointer;
      margin-bottom: .55rem;
      transition: background .2s;
    }
    .btn-social:hover { background: var(--arena); }

    /* ── Enlace inferior ── */
    .auth-cambiar {
      text-align: center;
      font-size: .82rem;
      color: var(--gris);
      margin-top: 1rem;
      padding-top: 1rem;
      border-top: 1px solid var(--arena-dark);
    }
    .auth-cambiar a { color: var(--coral); font-weight: 600; cursor: pointer; }

    /* ── Volver ── */
    .volver-web {
      margin-top: 1.5rem;
      font-size: .85rem;
      color: rgba(255,255,255,.5);
      text-align: center;
    }
    .volver-web a { color: rgba(255,255,255,.8); font-weight: 600; }
    .volver-web a:hover { color: var(--dorado); }
  </style>
</head>
<body>

<!-- Logo -->
<div class="auth-logo">
  <a href="index.php" class="logo">
    <div class="logo-icon" style="width:44px;height:44px;font-size:1.3rem;">⚓</div>
    <span class="logo-text">Mare <span>Nostrum</span></span>
  </a>
  <p>Tu agencia de viajes de confianza</p>
</div>

<!-- Caja principal -->
<div class="auth-box">

  <!-- Pestañas -->
  <div class="auth-tabs">
    <button class="auth-tab <?= $ctrl->pestana === 'login'    ? 'activa' : '' ?>"
            onclick="cambiarPestana('login')">
      🔑 Iniciar sesión
    </button>
    <button class="auth-tab <?= $ctrl->pestana === 'registro' ? 'activa' : '' ?>"
            onclick="cambiarPestana('registro')">
      ✨ Crear cuenta
    </button>
  </div>

  <!-- ══════════════════════════════
       PANEL LOGIN
  ══════════════════════════════ -->
  <div class="auth-panel <?= $ctrl->pestana === 'login' ? 'visible' : '' ?>"
       id="panel-login">

    <h2>Bienvenido de nuevo</h2>
    <p class="subtitulo">Accede para gestionar tus reservas y viajes.</p>

    <?php if ($ctrl->mensajeLogin !== ''): ?>
      <div class="alerta alerta-<?= $ctrl->tipoLogin ?>">
        <?= $ctrl->tipoLogin === 'exito' ? '✅' : '⚠️' ?>
        <?= htmlspecialchars($ctrl->mensajeLogin) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php" autocomplete="on">
      <input type="hidden" name="accion" value="login">

      <div class="campo-grupo">
        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email"
               placeholder="tu@correo.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
               required autocomplete="email">
      </div>

      <div class="campo-grupo">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password"
               placeholder="••••••••"
               required autocomplete="current-password">
      </div>

      <div class="login-opciones">
        <label class="recuerdame">
          <input type="checkbox" name="recordar"> Recuérdame
        </label>
        <a href="#" class="olvide">¿Olvidaste la contraseña?</a>
      </div>

      <button type="submit" class="btn btn-primary btn-full btn-lg">
        Entrar →
      </button>
    </form>

    <div class="divisor">o continúa con</div>
    <button class="btn-social"><span>🔵</span> Continuar con Google</button>
    <button class="btn-social"><span>🔷</span> Continuar con Facebook</button>

    <div class="auth-cambiar">
      ¿No tienes cuenta?
      <a onclick="cambiarPestana('registro')">Regístrate gratis</a>
    </div>
  </div>


  <!-- ══════════════════════════════
       PANEL REGISTRO
  ══════════════════════════════ -->
  <div class="auth-panel <?= $ctrl->pestana === 'registro' ? 'visible' : '' ?>"
       id="panel-registro">

    <h2>Crea tu cuenta</h2>
    <p class="subtitulo">Únete y empieza a planificar tu próxima aventura.</p>

    <?php if ($ctrl->mensajeReg !== ''): ?>
      <div class="alerta alerta-<?= $ctrl->tipoReg ?>">
        <?= $ctrl->tipoReg === 'exito' ? '✅' : '⚠️' ?>
        <?= htmlspecialchars($ctrl->mensajeReg) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php" autocomplete="on">
      <input type="hidden" name="accion" value="registro">

      <!-- Nombre -->
      <div class="campo-grupo">
        <label for="nombre">Nombre *</label>
        <input type="text" id="nombre" name="nombre"
               placeholder="Tu nombre"
               value="<?= htmlspecialchars($ctrl->camposReg['nombre'] ?? '') ?>"
               class="<?= isset($ctrl->erroresReg['nombre']) ? 'campo-invalido' : '' ?>"
               required autocomplete="given-name">
        <?php if (isset($ctrl->erroresReg['nombre'])): ?>
          <div class="campo-error-msg">⚠ <?= htmlspecialchars($ctrl->erroresReg['nombre']) ?></div>
        <?php endif; ?>
      </div>

      <!-- Email -->
      <div class="campo-grupo">
        <label for="email_reg">Correo electrónico *</label>
        <input type="email" id="email_reg" name="email_reg"
               placeholder="tu@correo.com"
               value="<?= htmlspecialchars($ctrl->camposReg['email'] ?? '') ?>"
               class="<?= isset($ctrl->erroresReg['email_reg']) ? 'campo-invalido' : '' ?>"
               required autocomplete="email">
        <?php if (isset($ctrl->erroresReg['email_reg'])): ?>
          <div class="campo-error-msg">⚠ <?= htmlspecialchars($ctrl->erroresReg['email_reg']) ?></div>
        <?php endif; ?>
      </div>

      <!-- Contraseña -->
      <div class="campo-grupo">
        <label for="password_reg">Contraseña *</label>
        <input type="password" id="password_reg" name="password_reg"
               placeholder="Mínimo 6 caracteres"
               class="<?= isset($ctrl->erroresReg['password_reg']) ? 'campo-invalido' : '' ?>"
               oninput="medirFortaleza(this.value)"
               required autocomplete="new-password">
        <div class="pass-barra-wrap">
          <div class="pass-barra" id="pass-barra"></div>
        </div>
        <div class="pass-hint" id="pass-hint">Introduce tu contraseña</div>
        <?php if (isset($ctrl->erroresReg['password_reg'])): ?>
          <div class="campo-error-msg">⚠ <?= htmlspecialchars($ctrl->erroresReg['password_reg']) ?></div>
        <?php endif; ?>
      </div>

      <p style="font-size:.76rem;color:var(--gris);margin-bottom:1rem;line-height:1.5;">
        Al registrarte aceptas nuestros
        <a href="#" style="color:var(--coral);">Términos de uso</a> y
        <a href="#" style="color:var(--coral);">Política de privacidad</a>.
        Las cuentas creadas aquí son siempre de tipo cliente.
      </p>

      <button type="submit" class="btn btn-primary btn-full btn-lg">
        Crear cuenta ✨
      </button>
    </form>

    <div class="auth-cambiar">
      ¿Ya tienes cuenta?
      <a onclick="cambiarPestana('login')">Inicia sesión</a>
    </div>
  </div>

</div><!-- /auth-box -->

<div class="volver-web">
  <a href="index.php">← Volver a la web</a>
</div>

<script>
// ── Cambiar pestaña ──────────────────────────────────────────────────
function cambiarPestana(tab) {
  ['login','registro'].forEach(t => {
    document.getElementById('panel-' + t).classList.toggle('visible', t === tab);
  });
  document.querySelectorAll('.auth-tab').forEach((btn, i) => {
    btn.classList.toggle('activa', (i === 0 && tab === 'login') || (i === 1 && tab === 'registro'));
  });
  history.replaceState(null, '', '?tab=' + tab);
}

// ── Barra de fortaleza de contraseña ────────────────────────────────
function medirFortaleza(val) {
  const barra = document.getElementById('pass-barra');
  const hint  = document.getElementById('pass-hint');

  if (!val) {
    barra.style.width = '0'; hint.textContent = 'Introduce tu contraseña';
    hint.style.color = 'var(--gris)'; return;
  }

  let pts = 0;
  if (val.length >= 6)            pts++;
  if (val.length >= 10)           pts++;
  if (/[A-Z]/.test(val))          pts++;
  if (/[0-9]/.test(val))          pts++;
  if (/[^A-Za-z0-9]/.test(val))   pts++;

  const niveles = [
    { w: '20%',  color: '#e8735a', txt: 'Muy débil'   },
    { w: '40%',  color: '#e8735a', txt: 'Débil'       },
    { w: '60%',  color: '#f0a500', txt: 'Regular'     },
    { w: '80%',  color: '#c9a84c', txt: 'Buena'       },
    { w: '100%', color: '#2a8a4a', txt: 'Muy segura ✓'},
  ];
  const n = Math.min(pts, 4);
  barra.style.width      = niveles[n].w;
  barra.style.background = niveles[n].color;
  hint.textContent       = niveles[n].txt;
  hint.style.color       = niveles[n].color;
}
</script>

</body>
</html>
