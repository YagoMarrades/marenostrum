<?php
// ============================================================
//  models/resultadosmodel.php — Capa de DATOS para búsqueda
//  TravelWeb/models/resultadosmodel.php
// ============================================================

class ResultadosModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function buscarViajes(
        string $destino   = '',
        string $categoria = '',
        string $salida    = '',
        string $vuelta    = ''
    ): array {
        $where  = ['v.activo = 1'];
        $params = [];

        if ($destino !== '') {
            $where[] = '(d.ciudad LIKE :destino_ciudad OR p.nombre LIKE :destino_pais OR v.nombre LIKE :destino_viaje)';
            $params[':destino_ciudad'] = '%' . $destino . '%';
            $params[':destino_pais']   = '%' . $destino . '%';
            $params[':destino_viaje']  = '%' . $destino . '%';
        }

        if ($categoria !== '') {
            $where[]              = 'c.nombre = :categoria';
            $params[':categoria'] = $categoria;
        }

        $joinSalidas = '';
        if ($salida !== '' || $vuelta !== '') {
            $joinSalidas = "JOIN salidas s ON s.viaje_id = v.id AND s.estado != 'cancelado'";
            if ($salida !== '') {
                $where[]           = 's.fecha_salida >= :salida';
                $params[':salida'] = $salida;
            }
            if ($vuelta !== '') {
                $where[]           = 's.fecha_vuelta <= :vuelta';
                $params[':vuelta'] = $vuelta;
            }
        }

        $sql = "SELECT DISTINCT
                    v.id, v.nombre, v.descripcion_corta,
                    v.precio_base, v.precio_tachado,
                    v.duracion_noches, v.rating, v.badge, v.imagen, v.regimen,
                    v.plazas_libres, v.incluye_vuelo, v.incluye_hotel, v.incluye_traslado,
                    d.ciudad, d.emoji, d.color_hex AS color,
                    p.nombre AS pais, p.emoji AS pais_emoji,
                    c.nombre AS categoria, c.icono AS categoria_icono
                FROM viajes v
                JOIN destinos d         ON d.id = v.destino_id
                JOIN paises   p         ON p.id = d.pais_id
                JOIN categorias_viaje c ON c.id = v.categoria_id
                {$joinSalidas}
               WHERE " . implode(' AND ', $where) . "
               ORDER BY v.destacado DESC, v.rating DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtenerSalidasViaje(int $viajeId, string $salida = '', string $vuelta = ''): array
    {
        $where  = ["viaje_id = :id", "estado != 'cancelado'"];
        $params = [':id' => $viajeId];

        if ($salida !== '') { $where[] = 'fecha_salida >= :salida'; $params[':salida'] = $salida; }
        if ($vuelta !== '') { $where[] = 'fecha_vuelta <= :vuelta'; $params[':vuelta'] = $vuelta; }

        $stmt = $this->pdo->prepare(
            'SELECT fecha_salida, fecha_vuelta, precio_extra, plazas_libres, estado
               FROM salidas WHERE ' . implode(' AND ', $where) . ' ORDER BY fecha_salida ASC LIMIT 3'
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtenerCategorias(): array
    {
        return $this->pdo->query('SELECT nombre FROM categorias_viaje ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
    }
}