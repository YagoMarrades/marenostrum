<?php
// ============================================================
//  models/resenamodel.php — Reseñas de viajes
//  TravelWeb/models/resenamodel.php
// ============================================================

class ResenaModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // ── Comprobaciones de acceso ──────────────────────────────────────

    /**
     * Comprueba que la reserva pertenece al usuario y tiene estado 'completada'.
     * NO comprueba si ya reseñó — eso lo hace yaReseno() por separado.
     */
    public function reservaCompletada(int $reservaId, int $usuarioId): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM reservas
              WHERE id = :rid AND usuario_id = :uid AND estado = 'completada'"
        );
        $stmt->execute([':rid' => $reservaId, ':uid' => $usuarioId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /**
     * Comprueba si el usuario ya reseñó el viaje concreto
     * asociado a esta reserva.
     * Busca directamente en valoraciones por usuario + viaje_id.
     */
    public function yaReseno(int $reservaId, int $usuarioId): bool
    {
        // Obtener viaje_id de esta reserva
        $stmt = $this->pdo->prepare(
            "SELECT s.viaje_id
               FROM reservas r
               JOIN salidas s ON s.id = r.salida_id
              WHERE r.id = :rid AND r.usuario_id = :uid
              LIMIT 1"
        );
        $stmt->execute([':rid' => $reservaId, ':uid' => $usuarioId]);
        $row = $stmt->fetch();

        if (!$row) return false;

        // Buscar si este usuario ya valoró ese viaje
        $stmt2 = $this->pdo->prepare(
            "SELECT COUNT(*) FROM valoraciones
              WHERE viaje_id = :vid AND usuario_id = :uid"
        );
        $stmt2->execute([':vid' => $row['viaje_id'], ':uid' => $usuarioId]);
        return (int)$stmt2->fetchColumn() > 0;
    }

    // ── Datos del viaje para el formulario ───────────────────────────

    /**
     * Devuelve los datos de la reserva y su viaje asociado.
     * No filtra por estado — eso lo hace el controlador.
     */
    public function obtenerDatosReserva(int $reservaId, int $usuarioId): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT r.id AS reserva_id, r.localizador, r.estado,
                    s.fecha_salida, s.fecha_vuelta,
                    v.id AS viaje_id, v.nombre AS viaje_nombre, v.imagen,
                    d.ciudad, d.emoji, d.color_hex,
                    p.nombre AS pais
               FROM reservas r
               JOIN salidas  s ON s.id = r.salida_id
               JOIN viajes   v ON v.id = s.viaje_id
               JOIN destinos d ON d.id = v.destino_id
               JOIN paises   p ON p.id = d.pais_id
              WHERE r.id = :rid AND r.usuario_id = :uid
              LIMIT 1"
        );
        $stmt->execute([':rid' => $reservaId, ':uid' => $usuarioId]);
        return $stmt->fetch();
    }

    // ── Crear reseña ─────────────────────────────────────────────────

    /**
     * Inserta la reseña. Devuelve true si se insertó, false si ya existía.
     */
    public function crearResena(
        int    $viajeId,
        int    $usuarioId,
        int    $puntuacion,
        string $comentario
    ): bool {
        try {
            $this->pdo->prepare(
                "INSERT INTO valoraciones (viaje_id, usuario_id, puntuacion, comentario, aprobada)
                 VALUES (:vid, :uid, :punt, :com, 1)"
            )->execute([
                ':vid'  => $viajeId,
                ':uid'  => $usuarioId,
                ':punt' => $puntuacion,
                ':com'  => $comentario,
            ]);
            $this->actualizarRating($viajeId);
            return true;
        } catch (PDOException) {
            return false; // UNIQUE constraint: ya reseñó
        }
    }

    private function actualizarRating(int $viajeId): void
    {
        $stmt = $this->pdo->prepare(
            "SELECT AVG(puntuacion), COUNT(*) FROM valoraciones
              WHERE viaje_id = :vid AND aprobada = 1"
        );
        $stmt->execute([':vid' => $viajeId]);
        [$avg, $count] = $stmt->fetch(PDO::FETCH_NUM);

        $this->pdo->prepare(
            "UPDATE viajes SET rating = :avg, num_valoraciones = :cnt WHERE id = :vid"
        )->execute([
            ':avg' => round((float)$avg, 1),
            ':cnt' => (int)$count,
            ':vid' => $viajeId,
        ]);
    }

    // ── Reseñas públicas ─────────────────────────────────────────────

    public function obtenerResenasPorViaje(int $viajeId, int $limite = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT val.puntuacion, val.comentario, val.created_at,
                    u.nombre AS usuario_nombre,
                    LEFT(u.nombre, 1) AS inicial
               FROM valoraciones val
               JOIN usuarios u ON u.id = val.usuario_id
              WHERE val.viaje_id = :vid AND val.aprobada = 1
              ORDER BY val.created_at DESC
              LIMIT :lim"
        );
        $stmt->bindValue(':vid', $viajeId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limite,  PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}