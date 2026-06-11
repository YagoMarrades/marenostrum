<?php
// ============================================================
//  controllers/reservacontroller.php
//  TravelWeb/controllers/reservacontroller.php
// ============================================================

require_once __DIR__ . '/../models/reservamodel.php';

class ReservaController
{
    private ReservaModel $model;

    public string $modo          = 'formulario';
    public array  $viaje         = [];
    public array  $salidas       = [];
    public array  $misReservas   = [];
    public string $mensaje       = '';
    public string $tipoMensaje   = '';
    public array  $errores       = [];
    public array  $datosForm     = [];
    public array  $reservaCreada = [];

    public function __construct(PDO $pdo)
    {
        $this->model = new ReservaModel($pdo);
    }

    public function manejarPeticion(): void
    {
        // Solo usuarios logueados
        if (!isset($_SESSION['usuario'])) {
            header('Location: login.php?tab=login');
            exit;
        }

        // ── POST tiene prioridad absoluta ─────────────────────────────
        // Si viene un POST de reserva, procesarlo ANTES de cualquier GET
        if ($_SERVER['REQUEST_METHOD'] === 'POST'
            && ($_POST['accion_form'] ?? '') === 'crear_reserva') {
            $this->procesarReserva();
            return; // procesarReserva() pone $this->modo y termina
        }

        // ── Ruteo por GET ─────────────────────────────────────────────
        $accion = $_GET['accion'] ?? 'reservar';

        match ($accion) {
            'mis_reservas' => $this->cargarMisReservas(),
            'cancelar'     => $this->cancelarReserva(),
            default        => $this->cargarFormulario(),
        };
    }

    // ── Formulario ────────────────────────────────────────────────────

    private function cargarFormulario(): void
    {
        $this->modo = 'formulario';
        $id = (int)($_GET['viaje'] ?? 0);

        if ($id === 0) {
            header('Location: resultados.php');
            exit;
        }

        $this->viaje = $this->model->obtenerViaje($id) ?: [];

        if (empty($this->viaje)) {
            header('Location: resultados.php');
            exit;
        }

        $this->salidas = $this->model->obtenerSalidas($id);
    }

    // ── Procesar reserva ──────────────────────────────────────────────

    private function procesarReserva(): void
    {
        $viajeId  = (int)($_POST['viaje_id']   ?? 0);
        $salidaId = (int)($_POST['salida_id']  ?? 0);
        $adultos  = (int)($_POST['num_adultos'] ?? 1);
        $ninos    = (int)($_POST['num_ninos']   ?? 0);
        $notas    = trim($_POST['notas']        ?? '');

        // Guardar para repoblar el form si hay error
        $this->datosForm = compact('viajeId', 'salidaId', 'adultos', 'ninos', 'notas');

        // Cargar viaje y salidas (necesarios si hay error y hay que volver al form)
        $this->viaje   = $this->model->obtenerViaje($viajeId) ?: [];
        $this->salidas = $this->model->obtenerSalidas($viajeId);

        // ── Validaciones ─────────────────────────────────────────────
        if ($salidaId === 0)
            $this->errores['salida_id'] = 'Selecciona una fecha de salida.';

        if ($adultos < 1 || $adultos > 20)
            $this->errores['num_adultos'] = 'Número de adultos no válido (1-20).';

        if ($ninos < 0 || $ninos > 10)
            $this->errores['num_ninos'] = 'Número de niños no válido (0-10).';

        if (empty($this->errores) && !$this->model->hayPlazas($salidaId, $adultos + $ninos))
            $this->errores['salida_id'] = 'No hay suficientes plazas para esta salida.';

        // Si hay errores volver al formulario
        if (!empty($this->errores)) {
            $this->modo = 'formulario';
            return;
        }

        // ── Calcular precio ───────────────────────────────────────────
        $salidaData = array_values(array_filter(
            $this->salidas,
            fn($s) => (int)$s['id'] === $salidaId
        ));
        $salidaData  = $salidaData[0] ?? null;
        $precioExtra = $salidaData ? (float)$salidaData['precio_extra'] : 0;
        $precioPax   = (float)$this->viaje['precio_base'] + $precioExtra;
        $precioTotal = $precioPax * ($adultos + $ninos);

        // ── Insertar reserva ──────────────────────────────────────────
        $localizador = $this->model->generarLocalizador();
        $this->model->crearReserva(
            (int)$_SESSION['usuario_id'],
            $salidaId,
            $adultos,
            $ninos,
            $precioTotal,
            $localizador,
            $notas
        );

        // ── Mostrar confirmación ──────────────────────────────────────
        $this->modo = 'confirmacion';
        $this->reservaCreada = [
            'localizador'  => $localizador,
            'viaje_nombre' => $this->viaje['nombre'],
            'ciudad'       => $this->viaje['ciudad'],
            'pais'         => $this->viaje['pais'],
            'emoji'        => $this->viaje['emoji'],
            'fecha_salida' => $salidaData['fecha_salida'] ?? '',
            'fecha_vuelta' => $salidaData['fecha_vuelta'] ?? '',
            'num_adultos'  => $adultos,
            'num_ninos'    => $ninos,
            'precio_total' => $precioTotal,
            'notas'        => $notas,
        ];
    }

    // ── Mis reservas ──────────────────────────────────────────────────

    private function cargarMisReservas(): void
    {
        $this->modo        = 'mis_reservas';
        $this->misReservas = $this->model->obtenerReservasUsuario(
            (int)$_SESSION['usuario_id']
        );

        if (isset($_SESSION['reserva_msg'])) {
            $this->mensaje     = $_SESSION['reserva_msg'];
            $this->tipoMensaje = $_SESSION['reserva_tipo'] ?? 'exito';
            unset($_SESSION['reserva_msg'], $_SESSION['reserva_tipo']);
        }
    }

    // ── Cancelar reserva ──────────────────────────────────────────────

    private function cancelarReserva(): void
    {
        $reservaId = (int)($_GET['id'] ?? 0);
        $ok = $this->model->cancelarReserva($reservaId, (int)$_SESSION['usuario_id']);

        $_SESSION['reserva_msg']  = $ok
            ? 'Reserva cancelada correctamente.'
            : 'No se pudo cancelar (solo se pueden cancelar reservas pendientes o confirmadas).';
        $_SESSION['reserva_tipo'] = $ok ? 'exito' : 'error';

        header('Location: reservar.php?accion=mis_reservas');
        exit;
    }

    // ── Helpers ───────────────────────────────────────────────────────

    public static function badgeEstado(string $estado): string
    {
        return match ($estado) {
            'pendiente'  => '<span style="background:#fff3cd;color:#856404;padding:.2rem .65rem;border-radius:50px;font-size:.72rem;font-weight:700;">⏳ Pendiente</span>',
            'confirmada' => '<span style="background:#cce5ff;color:#004085;padding:.2rem .65rem;border-radius:50px;font-size:.72rem;font-weight:700;">✅ Confirmada</span>',
            'pagada'     => '<span style="background:#d4edda;color:#1a5c2a;padding:.2rem .65rem;border-radius:50px;font-size:.72rem;font-weight:700;">💳 Pagada</span>',
            'cancelada'  => '<span style="background:#fce8e6;color:#8a1a1a;padding:.2rem .65rem;border-radius:50px;font-size:.72rem;font-weight:700;">❌ Cancelada</span>',
            'completada' => '<span style="background:#e2e8f0;color:#444;padding:.2rem .65rem;border-radius:50px;font-size:.72rem;font-weight:700;">🏁 Completada</span>',
            default      => htmlspecialchars($estado),
        };
    }
}