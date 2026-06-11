<?php
// ============================================================
//  models/reservamodel.php — Reservas de clientes
//  TravelWeb/models/reservamodel.php
// ============================================================

class ReservaModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // ── Datos del viaje para mostrar en el formulario ─────────────────

    /** Obtiene toda la info de un viaje activo por ID. */
    public function obtenerViaje(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT v.*, d.ciudad, d.emoji, d.color_hex,
                    p.nombre AS pais, p.emoji AS pais_emoji,
                    c.nombre AS categoria
               FROM viajes v
               JOIN destinos d         ON d.id = v.destino_id
               JOIN paises   p         ON p.id = d.pais_id
               JOIN categorias_viaje c ON c.id = v.categoria_id
              WHERE v.id = :id AND v.activo = 1
              LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** Devuelve las salidas disponibles (no agotadas) de un viaje. */
    public function obtenerSalidas(int $viajeId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, fecha_salida, fecha_vuelta, precio_extra, plazas_libres, estado
               FROM salidas
              WHERE viaje_id = :id
                AND estado != 'agotado'
                AND fecha_salida >= CURDATE()
              ORDER BY fecha_salida ASC"
        );
        $stmt->execute([':id' => $viajeId]);
        return $stmt->fetchAll();
    }

    // ── Crear reserva ─────────────────────────────────────────────────

    /** Comprueba si hay plazas libres suficientes en una salida. */
    public function hayPlazas(int $salidaId, int $totalViajeros): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT plazas_libres FROM salidas WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $salidaId]);
        $row = $stmt->fetch();
        return $row && (int)$row['plazas_libres'] >= $totalViajeros;
    }

    /** Genera un localizador único tipo MN-XXXXXX. */
    public function generarLocalizador(): string
    {
        do {
            $loc = 'MN-' . strtoupper(substr(md5(uniqid('', true)), 0, 6));
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM reservas WHERE localizador = :loc');
            $stmt->execute([':loc' => $loc]);
        } while ((int)$stmt->fetchColumn() > 0);
        return $loc;
    }

    /**
     * Inserta la reserva y descuenta plazas de la salida.
     * Devuelve el ID de la nueva reserva.
     */
    public function crearReserva(
        int    $usuarioId,
        int    $salidaId,
        int    $numAdultos,
        int    $numNinos,
        float  $precioTotal,
        string $localizador,
        string $notas
    ): int {
        // Insertar reserva
        $this->pdo->prepare(
            "INSERT INTO reservas
               (usuario_id, salida_id, num_adultos, num_ninos,
                precio_total, estado, localizador, notas)
             VALUES
               (:uid, :sid, :adultos, :ninos,
                :precio, 'pendiente', :loc, :notas)"
        )->execute([
            ':uid'     => $usuarioId,
            ':sid'     => $salidaId,
            ':adultos' => $numAdultos,
            ':ninos'   => $numNinos,
            ':precio'  => $precioTotal,
            ':loc'     => $localizador,
            ':notas'   => $notas,
        ]);

        $reservaId = (int)$this->pdo->lastInsertId();

        // Descontar plazas y actualizar estado si quedan pocas
        $total = $numAdultos + $numNinos;
        $this->pdo->prepare(
            "UPDATE salidas
                SET plazas_libres = GREATEST(0, plazas_libres - :total),
                    estado = CASE
                        WHEN plazas_libres - :total2 <= 0 THEN 'agotado'
                        WHEN plazas_libres - :total3 <= 3 THEN 'pocas_plazas'
                        ELSE 'disponible'
                    END
              WHERE id = :sid"
        )->execute([
            ':total'  => $total,
            ':total2' => $total,
            ':total3' => $total,
            ':sid'    => $salidaId,
        ]);

        return $reservaId;
    }

    // ── Mis reservas ──────────────────────────────────────────────────

    /** Devuelve todas las reservas de un usuario con detalles del viaje. */
    public function obtenerReservasUsuario(int $usuarioId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT r.id, r.localizador, r.estado, r.num_adultos, r.num_ninos,
                    r.precio_total, r.notas, r.created_at,
                    s.fecha_salida, s.fecha_vuelta,
                    v.nombre  AS viaje_nombre,
                    v.duracion_noches,
                    v.imagen,
                    d.ciudad, d.emoji, d.color_hex,
                    p.nombre  AS pais
               FROM reservas r
               JOIN salidas  s ON s.id = r.salida_id
               JOIN viajes   v ON v.id = s.viaje_id
               JOIN destinos d ON d.id = v.destino_id
               JOIN paises   p ON p.id = d.pais_id
              WHERE r.usuario_id = :uid
              ORDER BY r.created_at DESC"
        );
        $stmt->execute([':uid' => $usuarioId]);
        return $stmt->fetchAll();
    }

    /** Cancela una reserva del usuario (solo si está pendiente o confirmada). */
    public function cancelarReserva(int $reservaId, int $usuarioId): bool
    {
        // Obtener datos antes de cancelar para devolver plazas
        $stmt = $this->pdo->prepare(
            "SELECT r.salida_id, r.num_adultos + r.num_ninos AS total_viajeros, r.estado
               FROM reservas r
              WHERE r.id = :rid AND r.usuario_id = :uid
              LIMIT 1"
        );
        $stmt->execute([':rid' => $reservaId, ':uid' => $usuarioId]);
        $r = $stmt->fetch();

        if (!$r || !in_array($r['estado'], ['pendiente', 'confirmada'])) {
            return false;
        }

        // Cancelar reserva
        $this->pdo->prepare(
            "UPDATE reservas SET estado = 'cancelada' WHERE id = :rid AND usuario_id = :uid"
        )->execute([':rid' => $reservaId, ':uid' => $usuarioId]);

        // Devolver plazas a la salida
        $this->pdo->prepare(
            "UPDATE salidas
                SET plazas_libres = plazas_libres + :total,
                    estado = CASE
                        WHEN plazas_libres + :total2 > 3 THEN 'disponible'
                        ELSE 'pocas_plazas'
                    END
              WHERE id = :sid"
        )->execute([
            ':total'  => $r['total_viajeros'],
            ':total2' => $r['total_viajeros'],
            ':sid'    => $r['salida_id'],
        ]);

        return true;
    }
}