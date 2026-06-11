<?php
// ============================================================
//  models/menumodel.php
// ============================================================
class MenuModel
{
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function obtenerUsuarioPorEmail(string $email): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, nombre, password_hash, es_admin FROM usuarios WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    public function actualizarUltimoLogin(int $id): void
    {
        $this->pdo->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = :id')
                  ->execute([':id' => $id]);
    }

    public function obtenerViajesDestacados(int $limite = 6): array
    {
        return $this->pdo->query(
            "SELECT id, viaje_nombre AS nombre,
                    CONCAT(duracion_noches, ' noches') AS duracion,
                    FORMAT(precio_base, 0, 'es_ES')    AS precio,
                    FLOOR(rating)                      AS rating,
                    pais_emoji AS emoji, color_hex AS color, badge, imagen
               FROM v_viajes_completos WHERE destacado = 1 LIMIT {$limite}"
        )->fetchAll();
    }

    public function obtenerMiniDestinos(int $limite = 4): array
    {
        return $this->pdo->query(
            "SELECT ciudad AS lugar,
                    CONCAT(duracion_noches, ' noches')           AS noches,
                    CONCAT(FORMAT(precio_base, 0, 'es_ES'), '€') AS precio,
                    pais_emoji AS emoji, color_hex AS color
               FROM v_viajes_completos WHERE destacado = 0
               GROUP BY ciudad ORDER BY precio_base ASC LIMIT {$limite}"
        )->fetchAll();
    }

    public function obtenerTestimonios(int $limite = 4): array
    {
        return $this->pdo->query(
            "SELECT val.comentario AS texto,
                    val.puntuacion,
                    u.nombre       AS nombre,
                    CONCAT(d.ciudad, ', ', p.nombre) AS lugar,
                    LEFT(u.nombre, 1)                AS inicial
               FROM valoraciones val
               JOIN usuarios u  ON u.id  = val.usuario_id
               JOIN viajes   vi ON vi.id = val.viaje_id
               JOIN destinos d  ON d.id  = vi.destino_id
               JOIN paises   p  ON p.id  = d.pais_id
              WHERE val.aprobada = 1
              ORDER BY val.created_at DESC LIMIT {$limite}"
        )->fetchAll();
    }

    public function obtenerDestinosClima(int $limite = 4): array
    {
        return $this->pdo->query(
            "SELECT d.ciudad, d.emoji AS icono
               FROM destinos d JOIN viajes v ON v.destino_id = d.id
              WHERE v.activo = 1 AND v.destacado = 1
              GROUP BY d.id ORDER BY RAND() LIMIT {$limite}"
        )->fetchAll();
    }

    public function obtenerCategorias(): array
    {
        return $this->pdo->query('SELECT nombre FROM categorias_viaje ORDER BY id')
                         ->fetchAll(PDO::FETCH_COLUMN);
    }

    public function contarReservasUsuario(int $uid): int
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM reservas WHERE usuario_id = :uid AND estado != 'cancelada'"
        );
        $stmt->execute([':uid' => $uid]);
        return (int)$stmt->fetchColumn();
    }
}
