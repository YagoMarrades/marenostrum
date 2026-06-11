<?php
// ============================================================
//  controllers/resenacontroller.php
//  TravelWeb/controllers/resenacontroller.php
// ============================================================

require_once __DIR__ . '/../models/resenamodel.php';

class ResenaController
{
    private ResenaModel $model;

    public string $modo       = 'formulario';
    public array  $reserva    = [];
    public string $mensaje    = '';
    public string $tipoMsg    = '';
    public array  $errores    = [];
    public int    $puntuacion = 0;
    public string $comentario = '';

    public function __construct(PDO $pdo)
    {
        $this->model = new ResenaModel($pdo);
    }

    public function manejarPeticion(): void
    {
        if (!isset($_SESSION['usuario'])) {
            header('Location: login.php');
            exit;
        }

        $reservaId = (int)($_GET['reserva'] ?? $_POST['reserva_id'] ?? 0);
        $usuarioId = (int)$_SESSION['usuario_id'];

        // GET accion=gracias: mostrar confirmación desde sesión (PRG pattern)
        if (($_GET['accion'] ?? '') === 'gracias' && isset($_SESSION['resena_ok'])) {
            $datos            = $_SESSION['resena_ok'];
            unset($_SESSION['resena_ok']);
            $this->modo       = 'confirmacion';
            $this->puntuacion = (int)$datos['puntuacion'];
            $this->comentario = $datos['comentario'];
            return;
        }

        if ($reservaId === 0) {
            header('Location: reservar.php?accion=mis_reservas');
            exit;
        }

        // POST: procesar envío
        if ($_SERVER['REQUEST_METHOD'] === 'POST'
            && ($_POST['accion_form'] ?? '') === 'crear_resena') {
            $this->procesarResena($reservaId, $usuarioId);
            return;
        }

        // GET: mostrar formulario
        $this->cargarFormulario($reservaId, $usuarioId);
    }

    // ── Cargar formulario ─────────────────────────────────────────────

    private function cargarFormulario(int $reservaId, int $usuarioId): void
    {
        // 1. Obtener datos de la reserva (sin filtrar por estado aún)
        $reserva = $this->model->obtenerDatosReserva($reservaId, $usuarioId);

        if (!$reserva) {
            $this->modo    = 'error';
            $this->mensaje = 'Reserva no encontrada.';
            return;
        }

        // 2. Comprobar que está completada
        if (!$this->model->reservaCompletada($reservaId, $usuarioId)) {
            $this->modo    = 'error';
            $this->mensaje = 'Solo puedes reseñar reservas con estado "completada".';
            return;
        }

        // 3. Comprobar que no ha reseñado ya este viaje
        if ($this->model->yaReseno($reservaId, $usuarioId)) {
            $this->modo    = 'error';
            $this->mensaje = 'Ya has dejado una reseña para este viaje.';
            return;
        }

        $this->reserva = $reserva;
        $this->modo    = 'formulario';
    }

    // ── Procesar reseña ───────────────────────────────────────────────

    private function procesarResena(int $reservaId, int $usuarioId): void
    {
        $puntuacion = (int)($_POST['puntuacion'] ?? 0);
        $comentario = trim($_POST['comentario']  ?? '');

        $this->puntuacion = $puntuacion;
        $this->comentario = $comentario;
        $this->reserva    = $this->model->obtenerDatosReserva($reservaId, $usuarioId) ?: [];

        // Validaciones
        if ($puntuacion < 1 || $puntuacion > 5)
            $this->errores['puntuacion'] = 'Selecciona una puntuación entre 1 y 5 estrellas.';

        if ($comentario === '')
            $this->errores['comentario'] = 'El comentario no puede estar vacío.';
        elseif (mb_strlen($comentario) < 10)
            $this->errores['comentario'] = 'El comentario debe tener al menos 10 caracteres.';
        elseif (mb_strlen($comentario) > 1000)
            $this->errores['comentario'] = 'El comentario no puede superar los 1000 caracteres.';

        if (!empty($this->errores)) {
            $this->modo = 'formulario';
            return;
        }

        // Insertar
        $viajeId = (int)($this->reserva['viaje_id'] ?? 0);
        $ok = $this->model->crearResena($viajeId, $usuarioId, $puntuacion, $comentario);

        if ($ok) {
            // Guardar datos de confirmación en sesión y redirigir (PRG pattern)
            $_SESSION['resena_ok'] = [
                'puntuacion' => $puntuacion,
                'comentario' => $comentario,
            ];
            header('Location: resena.php?accion=gracias');
            exit;
        }

        $this->modo    = 'error';
        $this->mensaje = 'Ya existe una reseña tuya para este viaje.';
    }

    public static function estrellas(int $n): string
    {
        $n = max(0, min(5, $n));
        return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
    }
}