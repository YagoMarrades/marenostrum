<?php
// ============================================================
//  controllers/resultadoscontroller.php
//  TravelWeb/controllers/resultadoscontroller.php
// ============================================================

require_once __DIR__ . '/../models/resultadosmodel.php';

class ResultadosController
{
    private ResultadosModel $model;

    public string $destino   = '';
    public string $categoria = '';
    public string $salida    = '';
    public string $vuelta    = '';
    public array  $resultados  = [];
    public array  $categorias  = [];
    public int    $total       = 0;
    public bool   $buscado     = false;
    public array  $salidas     = [];

    public function __construct(PDO $pdo)
    {
        $this->model = new ResultadosModel($pdo);
    }

    public function manejarPeticion(): void
    {
        $this->destino   = trim($_GET['destino']   ?? '');
        $this->categoria = trim($_GET['categoria'] ?? '');
        $this->salida    = trim($_GET['salida']    ?? '');
        $this->vuelta    = trim($_GET['vuelta']    ?? '');

        if ($this->salida !== '' && !$this->fechaValida($this->salida)) $this->salida = '';
        if ($this->vuelta !== '' && !$this->fechaValida($this->vuelta)) $this->vuelta = '';

        $this->buscado    = ($this->destino !== '' || $this->categoria !== ''
                             || $this->salida !== '' || $this->vuelta !== '');
        $this->categorias = $this->model->obtenerCategorias();

        if ($this->buscado) {
            $this->resultados = $this->model->buscarViajes(
                $this->destino, $this->categoria, $this->salida, $this->vuelta
            );
            $this->total = count($this->resultados);

            foreach ($this->resultados as $v) {
                $this->salidas[$v['id']] = $this->model->obtenerSalidasViaje(
                    (int)$v['id'], $this->salida, $this->vuelta
                );
            }
        }
    }

    public static function estrellas(int $n): string
    {
        $n = max(0, min(5, $n));
        return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
    }

    public function etiquetaBusqueda(): string
    {
        $partes = [];
        if ($this->destino   !== '') $partes[] = '"' . htmlspecialchars($this->destino) . '"';
        if ($this->categoria !== '') $partes[] = htmlspecialchars($this->categoria);
        if ($this->salida    !== '') $partes[] = 'desde ' . date('d/m/Y', strtotime($this->salida));
        if ($this->vuelta    !== '') $partes[] = 'hasta ' . date('d/m/Y', strtotime($this->vuelta));
        return implode(' · ', $partes);
    }

    private function fechaValida(string $fecha): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $fecha);
        return $d && $d->format('Y-m-d') === $fecha;
    }
}
