<?php
// ============================================================
//  controllers/menucontroller.php
// ============================================================
require_once __DIR__ . '/../models/menumodel.php';

class MenuController
{
    private MenuModel $model;

    public string $mensajeLogin     = '';
    public string $tipoMensaje      = '';
    public bool   $sesionActiva     = false;
    public bool   $esAdmin          = false;
    public array  $viajesDestacados = [];
    public array  $miniDestinos     = [];
    public array  $testimonios      = [];
    public array  $destinosClima    = [];
    public array  $categorias       = [];
    public int    $numReservas      = 0;

    public array $paletaBg      = ['#f0e6f6','#fce8e0','#e0f4fc','#fdf3e0'];
    public array $tempsMuestra  = ['28°C','22°C','34°C','31°C'];
    public array $iconosMuestra = ['☀️','⛅','🌤️','☀️'];

    public function __construct(PDO $pdo) { $this->model = new MenuModel($pdo); }

    public function manejarPeticion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
            match ($_POST['accion']) {
                'logout' => $this->procesarLogout(),
                default  => null,
            };
        }

        $this->sesionActiva = isset($_SESSION['usuario']);
        $this->esAdmin      = (bool)($_SESSION['es_admin'] ?? false);
        $this->cargarDatos();
    }

    private function procesarLogout(): void
    {
        session_destroy();
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    private function cargarDatos(): void
    {
        $this->viajesDestacados = $this->model->obtenerViajesDestacados(6);
        $this->miniDestinos     = $this->model->obtenerMiniDestinos(4);
        $this->testimonios      = $this->model->obtenerTestimonios(4);
        $this->destinosClima    = $this->model->obtenerDestinosClima(4);
        $this->categorias       = $this->model->obtenerCategorias();

        if ($this->sesionActiva && isset($_SESSION['usuario_id'])) {
            $this->numReservas = $this->model->contarReservasUsuario((int)$_SESSION['usuario_id']);
        }
    }

    public static function estrellas(int $n): string
    {
        $n = max(0, min(5, $n));
        return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
    }
}
