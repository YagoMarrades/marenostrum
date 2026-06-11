<?php
// ============================================================
//  controllers/authcontroller.php
// ============================================================
require_once __DIR__ . '/../models/authmodel.php';

class AuthController
{
    private AuthModel $model;

    public string $pestana      = 'login';
    public string $mensajeLogin = '';
    public string $tipoLogin    = '';
    public string $mensajeReg   = '';
    public string $tipoReg      = '';
    public array  $erroresReg   = [];
    public array  $camposReg    = [];

    public function __construct(PDO $pdo) { $this->model = new AuthModel($pdo); }

    public function manejarPeticion(): void
    {
        if (isset($_SESSION['usuario'])) { header('Location: index.php'); exit; }

        $this->pestana = ($_GET['tab'] ?? 'login') === 'registro' ? 'registro' : 'login';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            match ($_POST['accion'] ?? '') {
                'login'    => $this->procesarLogin(),
                'registro' => $this->procesarRegistro(),
                default    => null,
            };
        }
    }

    private function procesarLogin(): void
    {
        $this->pestana = 'login';
        $email = trim($_POST['email']   ?? '');
        $pass  = $_POST['password']     ?? '';

        if ($email === '' || $pass === '') {
            $this->mensajeLogin = 'Completa todos los campos.';
            $this->tipoLogin    = 'error';
            return;
        }

        $u = $this->model->obtenerUsuarioPorEmail($email);

        if (!$u || !password_verify($pass, $u['password_hash'])) {
            $this->mensajeLogin = 'Correo o contraseña incorrectos.';
            $this->tipoLogin    = 'error';
            return;
        }

        $this->model->actualizarUltimoLogin((int)$u['id']);

        $_SESSION['usuario']        = $email;
        $_SESSION['usuario_id']     = (int)$u['id'];
        $_SESSION['nombre_usuario'] = $u['nombre'];
        $_SESSION['es_admin']       = (int)$u['es_admin'];

        header($u['es_admin'] ? 'Location: admin/index.php' : 'Location: index.php');
        exit;
    }

    private function procesarRegistro(): void
    {
        $this->pestana = 'registro';
        $nombre = trim($_POST['nombre']    ?? '');
        $email  = trim($_POST['email_reg'] ?? '');
        $pass   = $_POST['password_reg']   ?? '';

        $this->camposReg = compact('nombre', 'email');
        $errores = [];

        if ($nombre === '' || mb_strlen($nombre) < 2)
            $errores['nombre'] = 'El nombre debe tener al menos 2 caracteres.';

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
            $errores['email_reg'] = 'El formato del email no es válido.';
        elseif ($this->model->emailExiste($email))
            $errores['email_reg'] = 'Este email ya está registrado.';

        if ($pass === '' || mb_strlen($pass) < 6)
            $errores['password_reg'] = 'La contraseña debe tener al menos 6 caracteres.';

        if (!empty($errores)) {
            $this->erroresReg = $errores;
            $this->mensajeReg = 'Revisa los campos marcados.';
            $this->tipoReg    = 'error';
            return;
        }

        $id = $this->model->registrarUsuario($nombre, $email, password_hash($pass, PASSWORD_BCRYPT));

        $_SESSION['usuario']        = $email;
        $_SESSION['usuario_id']     = $id;
        $_SESSION['nombre_usuario'] = $nombre;
        $_SESSION['es_admin']       = 0;

        $_SESSION['flash_msg'] = "¡Bienvenido, {$nombre}! Tu cuenta se ha creado correctamente.";
        header('Location: index.php');
        exit;
    }
}
