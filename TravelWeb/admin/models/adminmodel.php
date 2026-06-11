<?php
// ============================================================
//  admin/models/adminmodel.php
// ============================================================
class AdminModel
{
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    // ── Viajes ───────────────────────────────────────────────────────

    public function listarViajes(): array
    {
        return $this->pdo->query(
            "SELECT v.id, v.nombre, v.precio_base, v.duracion_noches,
                    v.badge, v.destacado, v.activo, v.plazas_libres, v.rating, v.regimen,
                    d.ciudad, p.nombre AS pais, c.nombre AS categoria
               FROM viajes v
               JOIN destinos d         ON d.id = v.destino_id
               JOIN paises   p         ON p.id = d.pais_id
               JOIN categorias_viaje c ON c.id = v.categoria_id
              ORDER BY v.id DESC"
        )->fetchAll();
    }

    public function obtenerViajePorId(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM viajes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function crearViaje(array $d): int
    {
        $this->pdo->prepare(
            "INSERT INTO viajes
               (destino_id,categoria_id,nombre,descripcion_corta,descripcion_larga,
                precio_base,precio_tachado,duracion_noches,badge,
                incluye_vuelo,incluye_hotel,incluye_traslado,
                regimen,plazas_total,plazas_libres,destacado,activo)
             VALUES
               (:destino_id,:categoria_id,:nombre,:descripcion_corta,:descripcion_larga,
                :precio_base,:precio_tachado,:duracion_noches,:badge,
                :incluye_vuelo,:incluye_hotel,:incluye_traslado,
                :regimen,:plazas_total,:plazas_libres,:destacado,:activo)"
        )->execute($d);
        return (int)$this->pdo->lastInsertId();
    }

    public function actualizarViaje(int $id, array $d): void
    {
        $d[':id'] = $id;
        $this->pdo->prepare(
            "UPDATE viajes SET
               destino_id=:destino_id, categoria_id=:categoria_id, nombre=:nombre,
               descripcion_corta=:descripcion_corta, descripcion_larga=:descripcion_larga,
               precio_base=:precio_base, precio_tachado=:precio_tachado,
               duracion_noches=:duracion_noches, badge=:badge,
               incluye_vuelo=:incluye_vuelo, incluye_hotel=:incluye_hotel,
               incluye_traslado=:incluye_traslado, regimen=:regimen,
               plazas_total=:plazas_total, plazas_libres=:plazas_libres,
               destacado=:destacado, activo=:activo
             WHERE id=:id"
        )->execute($d);
    }

    public function eliminarViaje(int $id): void
    {
        $this->pdo->prepare('DELETE FROM viajes WHERE id = :id')->execute([':id' => $id]);
    }

    public function toggleDestacado(int $id): void
    {
        $this->pdo->prepare('UPDATE viajes SET destacado = NOT destacado WHERE id = :id')
                  ->execute([':id' => $id]);
    }

    public function toggleActivo(int $id): void
    {
        $this->pdo->prepare('UPDATE viajes SET activo = NOT activo WHERE id = :id')
                  ->execute([':id' => $id]);
    }

    // ── Usuarios ─────────────────────────────────────────────────────

    public function listarUsuarios(): array
    {
        return $this->pdo->query(
            "SELECT id, nombre, email, es_admin, ultimo_login, created_at
               FROM usuarios ORDER BY id DESC"
        )->fetchAll();
    }

    public function obtenerUsuarioPorId(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT id, nombre, email, es_admin FROM usuarios WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function actualizarUsuario(int $id, array $d): void
    {
        $d[':id'] = $id;
        $this->pdo->prepare(
            'UPDATE usuarios SET nombre=:nombre, email=:email WHERE id=:id'
        )->execute($d);
    }

    public function eliminarUsuario(int $id): void
    {
        $this->pdo->prepare('DELETE FROM usuarios WHERE id = :id')->execute([':id' => $id]);
    }

    // ── Reservas ─────────────────────────────────────────────────────

    public function listarReservas(): array
    {
        return $this->pdo->query(
            "SELECT reserva_id, localizador, reserva_estado,
                    num_adultos, num_ninos, precio_total, fecha_reserva,
                    cliente_nombre, cliente_email,
                    viaje_nombre, ciudad, pais, fecha_salida, fecha_vuelta
               FROM v_reservas_completas ORDER BY fecha_reserva DESC"
        )->fetchAll();
    }

    public function actualizarEstadoReserva(int $id, string $estado): void
    {
        $this->pdo->prepare('UPDATE reservas SET estado=:estado WHERE id=:id')
                  ->execute([':estado' => $estado, ':id' => $id]);
    }

    public function eliminarReserva(int $id): void
    {
        $this->pdo->prepare('DELETE FROM reservas WHERE id = :id')->execute([':id' => $id]);
    }

    // ── Ofertas ──────────────────────────────────────────────────────

    public function listarOfertas(): array
    {
        return $this->pdo->query(
            "SELECT o.id, o.codigo, o.descripcion, o.descuento_pct, o.descuento_eur,
                    o.fecha_inicio, o.fecha_fin, o.activa, v.nombre AS viaje_nombre
               FROM ofertas o LEFT JOIN viajes v ON v.id = o.viaje_id
              ORDER BY o.id DESC"
        )->fetchAll();
    }

    public function crearOferta(array $d): void
    {
        $this->pdo->prepare(
            "INSERT INTO ofertas (viaje_id,codigo,descripcion,descuento_pct,descuento_eur,fecha_inicio,fecha_fin,activa)
             VALUES (:viaje_id,:codigo,:descripcion,:descuento_pct,:descuento_eur,:fecha_inicio,:fecha_fin,:activa)"
        )->execute($d);
    }

    public function eliminarOferta(int $id): void
    {
        $this->pdo->prepare('DELETE FROM ofertas WHERE id = :id')->execute([':id' => $id]);
    }

    public function toggleOferta(int $id): void
    {
        $this->pdo->prepare('UPDATE ofertas SET activa = NOT activa WHERE id = :id')
                  ->execute([':id' => $id]);
    }

    // ── Auxiliares ───────────────────────────────────────────────────

    public function listarDestinos(): array
    {
        return $this->pdo->query(
            "SELECT d.id, CONCAT(d.ciudad, ' (', p.nombre, ')') AS label
               FROM destinos d JOIN paises p ON p.id = d.pais_id ORDER BY d.ciudad"
        )->fetchAll();
    }

    public function listarPaises(): array
    {
        return $this->pdo->query(
            'SELECT id, nombre, emoji FROM paises ORDER BY nombre'
        )->fetchAll();
    }

    public function listarCategorias(): array
    {
        return $this->pdo->query('SELECT id, nombre FROM categorias_viaje ORDER BY nombre')->fetchAll();
    }

    public function listarViajesSimple(): array
    {
        return $this->pdo->query('SELECT id, nombre FROM viajes WHERE activo=1 ORDER BY nombre')->fetchAll();
    }

    public function crearDestino(int $paisId, string $ciudad, string $descripcion, string $emoji, string $colorHex, string $imagen): int
    {
        $this->pdo->prepare(
            "INSERT INTO destinos (pais_id, ciudad, descripcion, emoji, color_hex, imagen)
             VALUES (:pais_id, :ciudad, :descripcion, :emoji, :color_hex, :imagen)"
        )->execute([
            ':pais_id'     => $paisId,
            ':ciudad'      => $ciudad,
            ':descripcion' => $descripcion,
            ':emoji'       => $emoji,
            ':color_hex'   => $colorHex,
            ':imagen'      => $imagen,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function actualizarImagenViaje(int $viajeId, string $ruta): void
    {
        $this->pdo->prepare(
            'UPDATE viajes SET imagen = :img WHERE id = :id'
        )->execute([':img' => $ruta, ':id' => $viajeId]);
    }

    // ── Dashboard ────────────────────────────────────────────────────

    public function estadisticas(): array
    {
        return [
            'total_viajes'    => (int)$this->pdo->query('SELECT COUNT(*) FROM viajes')->fetchColumn(),
            'viajes_activos'  => (int)$this->pdo->query('SELECT COUNT(*) FROM viajes WHERE activo=1')->fetchColumn(),
            'total_usuarios'  => (int)$this->pdo->query('SELECT COUNT(*) FROM usuarios WHERE es_admin=0')->fetchColumn(),
            'total_reservas'  => (int)$this->pdo->query('SELECT COUNT(*) FROM reservas')->fetchColumn(),
            'ingresos'        => (float)$this->pdo->query("SELECT COALESCE(SUM(precio_total),0) FROM reservas WHERE estado IN ('pagada','completada')")->fetchColumn(),
            'ofertas_activas' => (int)$this->pdo->query('SELECT COUNT(*) FROM ofertas WHERE activa=1')->fetchColumn(),
        ];
    }
}