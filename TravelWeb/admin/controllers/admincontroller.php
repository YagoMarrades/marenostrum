<?php
// ============================================================
//  admin/controllers/admincontroller.php
// ============================================================
require_once __DIR__ . '/../models/adminmodel.php';

class AdminController
{
    private AdminModel $model;

    public string $seccion      = 'dashboard';
    public string $accionForm   = '';
    public string $mensaje      = '';
    public string $tipoMensaje  = '';
    public array  $viajes       = [];
    public array  $usuarios     = [];
    public array  $reservas     = [];
    public array  $ofertas      = [];
    public array  $stats        = [];
    public array  $destinos     = [];
    public array  $paises       = [];
    public array  $categorias   = [];
    public array  $viajesSimple = [];
    public array  $itemEditar   = [];
    public bool   $esAdmin      = false;
    public bool   $mostrarFormDestino = false; // muestra el sub-form de nuevo destino

    public function __construct(PDO $pdo) {
        $this->model   = new AdminModel($pdo);
        $this->esAdmin = (bool)($_SESSION['es_admin'] ?? false);
    }

    public function manejarPeticion(): void
    {
        $this->seccion = $_GET['s'] ?? 'dashboard';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $a = $_POST['accion'] ?? '';
            match (true) {
                str_starts_with($a,'viaje_crear')    => $this->crearViaje(),
                str_starts_with($a,'viaje_editar')   => $this->editarViaje(),
                str_starts_with($a,'viaje_borrar')   => $this->borrarViaje(),
                str_starts_with($a,'viaje_toggle_d') => $this->toggleDestacado(),
                str_starts_with($a,'viaje_toggle_a') => $this->toggleActivo(),
                str_starts_with($a,'destino_crear')  => $this->crearDestino(),
                str_starts_with($a,'usuario_editar') => $this->editarUsuario(),
                str_starts_with($a,'usuario_borrar') => $this->borrarUsuario(),
                str_starts_with($a,'reserva_estado') => $this->cambiarEstadoReserva(),
                str_starts_with($a,'reserva_borrar') => $this->borrarReserva(),
                str_starts_with($a,'oferta_crear')   => $this->crearOferta(),
                str_starts_with($a,'oferta_toggle')  => $this->toggleOferta(),
                str_starts_with($a,'oferta_borrar')  => $this->borrarOferta(),
                default => null,
            };
        }

        $this->cargarSeccion();
    }

    private function cargarSeccion(): void
    {
        $this->stats = $this->model->estadisticas();
        match ($this->seccion) {
            'viajes'   => $this->cargarViajes(),
            'usuarios' => $this->cargarUsuarios(),
            'reservas' => $this->reservas  = $this->model->listarReservas(),
            'ofertas'  => $this->cargarOfertas(),
            default    => null,
        };
    }

    private function cargarViajes(): void
    {
        $this->viajes     = $this->model->listarViajes();
        $this->destinos   = $this->model->listarDestinos();
        $this->paises     = $this->model->listarPaises();
        $this->categorias = $this->model->listarCategorias();
        if (isset($_GET['editar'])) {
            $this->itemEditar = $this->model->obtenerViajePorId((int)$_GET['editar']) ?: [];
            $this->accionForm = 'editar';
        } elseif (isset($_GET['nuevo'])) {
            $this->accionForm = 'nuevo';
        }
        // Mostrar sub-form de nuevo destino si viene en GET
        if (isset($_GET['nuevo_destino'])) {
            $this->mostrarFormDestino = true;
        }
    }

    private function cargarUsuarios(): void
    {
        $this->usuarios = $this->model->listarUsuarios();
        if (isset($_GET['editar'])) { $this->itemEditar = $this->model->obtenerUsuarioPorId((int)$_GET['editar']) ?: []; $this->accionForm = 'editar'; }
    }

    private function cargarOfertas(): void
    {
        $this->ofertas      = $this->model->listarOfertas();
        $this->viajesSimple = $this->model->listarViajesSimple();
        if (isset($_GET['nuevo'])) $this->accionForm = 'nuevo';
    }

    // ── Viajes ───────────────────────────────────────────────────────
    private function crearViaje(): void  {
        try {
            $id = $this->model->crearViaje($this->datosViaje());
            $ruta = $this->subirImagen('imagen_viaje', 'img/viajes');
            if ($ruta) $this->model->actualizarImagenViaje($id, $ruta);
            $this->redirigir('viajes','Viaje creado correctamente.','exito');
        } catch (PDOException $e) { $this->mensaje=$e->getMessage(); $this->tipoMensaje='error'; }
    }

    private function editarViaje(): void {
        $id = (int)($_POST['id'] ?? 0);
        try {
            $this->model->actualizarViaje($id, $this->datosViaje());

            // Solo procesar imagen si se subió un archivo
            if (!empty($_FILES['imagen_viaje']['name'])) {
                $ruta = $this->subirImagen('imagen_viaje', 'img/viajes');
                if ($ruta) {
                    // Borrar imagen anterior del disco si existe
                    $viajeActual = $this->model->obtenerViajePorId($id);
                    if ($viajeActual && !empty($viajeActual['imagen'])) {
                        $rutaAnterior = __DIR__ . '/../../' . $viajeActual['imagen'];
                        if (file_exists($rutaAnterior)) {
                            @unlink($rutaAnterior);
                        }
                    }
                    $this->model->actualizarImagenViaje($id, $ruta);
                } else {
                    // subirImagen ya puso el mensaje de error, no redirigir
                    $this->seccion    = 'viajes';
                    $this->accionForm = 'editar';
                    $this->itemEditar = $this->model->obtenerViajePorId($id) ?: [];
                    $this->destinos   = $this->model->listarDestinos();
                    $this->categorias = $this->model->listarCategorias();
                    $this->paises     = $this->model->listarPaises();
                    $this->viajes     = $this->model->listarViajes();
                    return;
                }
            }

            $this->redirigir('viajes', 'Viaje actualizado correctamente.', 'exito');
        } catch (PDOException $e) {
            $this->mensaje     = 'Error al actualizar: ' . $e->getMessage();
            $this->tipoMensaje = 'error';
        }
    }
    private function borrarViaje(): void { try { $this->model->eliminarViaje((int)($_POST['id']??0)); $this->redirigir('viajes','Viaje eliminado.','exito'); } catch (PDOException) { $this->redirigir('viajes','No se pudo eliminar: tiene reservas asociadas.','error'); } }
    private function toggleDestacado(): void { $this->model->toggleDestacado((int)($_POST['id']??0)); $this->redirigir('viajes','Destacado actualizado.','exito'); }
    private function toggleActivo(): void    { $this->model->toggleActivo((int)($_POST['id']??0));    $this->redirigir('viajes','Estado actualizado.','exito'); }

    private function datosViaje(): array {
        return [
            ':destino_id'=>(int)($_POST['destino_id']??0), ':categoria_id'=>(int)($_POST['categoria_id']??0),
            ':nombre'=>trim($_POST['nombre']??''), ':descripcion_corta'=>trim($_POST['descripcion_corta']??''),
            ':descripcion_larga'=>trim($_POST['descripcion_larga']??''),
            ':precio_base'=>(float)($_POST['precio_base']??0),
            ':precio_tachado'=>($_POST['precio_tachado']!==''?(float)$_POST['precio_tachado']:null),
            ':duracion_noches'=>(int)($_POST['duracion_noches']??1),
            ':badge'=>trim($_POST['badge']??'')?:null,
            ':incluye_vuelo'=>isset($_POST['incluye_vuelo'])?1:0,
            ':incluye_hotel'=>isset($_POST['incluye_hotel'])?1:0,
            ':incluye_traslado'=>isset($_POST['incluye_traslado'])?1:0,
            ':regimen'=>$_POST['regimen']??'AD',
            ':plazas_total'=>(int)($_POST['plazas_total']??20),
            ':plazas_libres'=>(int)($_POST['plazas_libres']??20),
            ':destacado'=>isset($_POST['destacado'])?1:0,
            ':activo'=>isset($_POST['activo'])?1:0,
        ];
    }

    // ── Usuarios ─────────────────────────────────────────────────────
    private function editarUsuario(): void {
        $id=(int)($_POST['id']??0);
        if ($id===(int)$_SESSION['usuario_id']) { $this->redirigir('usuarios','No puedes editarte a ti mismo de esta forma.','error'); return; }
        $this->model->actualizarUsuario($id,[':nombre'=>trim($_POST['nombre']??''),':email'=>trim($_POST['email']??'')]);
        $this->redirigir('usuarios','Usuario actualizado.','exito');
    }
    private function borrarUsuario(): void {
        $id=(int)($_POST['id']??0);
        if ($id===(int)$_SESSION['usuario_id']) { $this->redirigir('usuarios','No puedes eliminarte a ti mismo.','error'); return; }
        try { $this->model->eliminarUsuario($id); $this->redirigir('usuarios','Usuario eliminado.','exito'); }
        catch (PDOException) { $this->redirigir('usuarios','No se pudo eliminar: tiene reservas asociadas.','error'); }
    }

    // ── Reservas ─────────────────────────────────────────────────────
    private function cambiarEstadoReserva(): void {
        $estados=['pendiente','confirmada','pagada','cancelada','completada'];
        $estado=$_POST['estado']??'';
        if (!in_array($estado,$estados)) { $this->redirigir('reservas','Estado no válido.','error'); return; }
        $this->model->actualizarEstadoReserva((int)($_POST['id']??0),$estado);
        $this->redirigir('reservas','Estado actualizado.','exito');
    }
    private function borrarReserva(): void { $this->model->eliminarReserva((int)($_POST['id']??0)); $this->redirigir('reservas','Reserva eliminada.','exito'); }

    // ── Ofertas ──────────────────────────────────────────────────────
    private function crearOferta(): void {
        $this->model->crearOferta([
            ':viaje_id'=>($_POST['viaje_id']!==''?(int)$_POST['viaje_id']:null),
            ':codigo'=>trim($_POST['codigo']??'')?:null,
            ':descripcion'=>trim($_POST['descripcion']??''),
            ':descuento_pct'=>($_POST['descuento_pct']!==''?(float)$_POST['descuento_pct']:null),
            ':descuento_eur'=>($_POST['descuento_eur']!==''?(float)$_POST['descuento_eur']:null),
            ':fecha_inicio'=>$_POST['fecha_inicio']??date('Y-m-d'),
            ':fecha_fin'=>$_POST['fecha_fin']??date('Y-m-d'),
            ':activa'=>isset($_POST['activa'])?1:0,
        ]);
        $this->redirigir('ofertas','Oferta creada.','exito');
    }
    private function toggleOferta(): void { $this->model->toggleOferta((int)($_POST['id']??0)); $this->redirigir('ofertas','Oferta actualizada.','exito'); }
    private function borrarOferta(): void  { $this->model->eliminarOferta((int)($_POST['id']??0)); $this->redirigir('ofertas','Oferta eliminada.','exito'); }

    // ── Util ─────────────────────────────────────────────────────────
    private function redirigir(string $s, string $msg, string $tipo): void {
        $_SESSION['admin_msg']=$msg; $_SESSION['admin_tipo']=$tipo;
        header("Location: index.php?s={$s}"); exit;
    }

    public function flashMensaje(): void {
        if (isset($_SESSION['admin_msg'])) {
            $this->mensaje=$_SESSION['admin_msg']; $this->tipoMensaje=$_SESSION['admin_tipo']??'exito';
            unset($_SESSION['admin_msg'],$_SESSION['admin_tipo']);
        }
    }

    // ── Upload de imagen ─────────────────────────────────────────────

    /**
     * Procesa el upload de una imagen del formulario.
     * $campo   = nombre del input type="file"
     * $carpeta = ruta relativa desde la raíz del proyecto (sin / final)
     * Devuelve la ruta relativa guardada, o '' si no se subió nada.
     */
    private function subirImagen(string $campo, string $carpeta): string
    {
        // Sin archivo seleccionado
        if (empty($_FILES[$campo]['name']) || $_FILES[$campo]['error'] === UPLOAD_ERR_NO_FILE) {
            return '';
        }

        $archivo = $_FILES[$campo];

        // Error de PHP en la subida
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            $this->mensaje     = 'Error al subir la imagen (código ' . $archivo['error'] . '). Comprueba el tamaño máximo de subida en php.ini.';
            $this->tipoMensaje = 'error';
            return '';
        }

        // Validar que es imagen real
        $tiposPermitidos = ['image/jpeg','image/png','image/webp','image/gif'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $archivo['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $tiposPermitidos)) {
            $this->mensaje     = 'Formato de imagen no válido. Usa JPG, PNG, WEBP o GIF.';
            $this->tipoMensaje = 'error';
            return '';
        }

        // Límite 5MB
        if ($archivo['size'] > 5 * 1024 * 1024) {
            $this->mensaje     = 'La imagen no puede superar los 5 MB.';
            $this->tipoMensaje = 'error';
            return '';
        }

        // Generar nombre único
        $ext      = match($mime) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
            default      => 'jpg',
        };
        $nombreArchivo = uniqid('img_', true) . '.' . $ext;

        // Ruta absoluta del servidor
        $dirAbsoluto = __DIR__ . '/../../' . $carpeta;
        if (!is_dir($dirAbsoluto)) {
            mkdir($dirAbsoluto, 0755, true);
        }

        $rutaAbsoluta = $dirAbsoluto . '/' . $nombreArchivo;

        if (!move_uploaded_file($archivo['tmp_name'], $rutaAbsoluta)) {
            $this->mensaje     = 'Error al guardar la imagen. Comprueba permisos de la carpeta.';
            $this->tipoMensaje = 'error';
            return '';
        }

        return $carpeta . '/' . $nombreArchivo;
    }

    // ── Crear destino ────────────────────────────────────────────────

    private function crearDestino(): void
    {
        $paisId      = (int)($_POST['d_pais_id']      ?? 0);
        $ciudad      = trim($_POST['d_ciudad']        ?? '');
        $descripcion = trim($_POST['d_descripcion']   ?? '');
        $emoji       = trim($_POST['d_emoji']         ?? '');
        $colorHex    = trim($_POST['d_color_hex']     ?? '#1a2e4a');

        if ($paisId === 0 || $ciudad === '') {
            $this->redirigir('viajes', 'País y ciudad son obligatorios para crear un destino.', 'error');
            return;
        }

        // Validar color hex
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $colorHex)) {
            $colorHex = '#1a2e4a';
        }

        // Imagen del destino (carpeta separada)
        $imagen = $this->subirImagen('d_imagen', 'img/destinos');

        try {
            $this->model->crearDestino($paisId, $ciudad, $descripcion, $emoji, $colorHex, $imagen);
            $this->redirigir('viajes', "Destino \"{$ciudad}\" creado. Ya puedes seleccionarlo en el formulario de viaje.", 'exito');
        } catch (PDOException $e) {
            $this->redirigir('viajes', 'Error al crear el destino: ' . $e->getMessage(), 'error');
        }
    }

    public static function estrellas(int $n): string { $n=max(0,min(5,$n)); return str_repeat('★',$n).str_repeat('☆',5-$n); }
}