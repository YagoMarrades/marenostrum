<?php
// ============================================================
//  db_connect.php — Conexión PDO (raíz del proyecto)
//  TravelWeb/db_connect.php
// ============================================================

// Ruta base web — ajusta si cambias el nombre de la carpeta
$BASE_URL = '/TravelWeb';

define('DB_HOST', 'localhost');
define('DB_NAME', 'marenostrum');  // ← nombre correcto de la BD
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHAR', 'utf8mb4');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHAR,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('<p style="font-family:sans-serif;color:#c00;padding:2rem;">
         ⚠️ Error de conexión a la base de datos.<br>
         <small>' . htmlspecialchars($e->getMessage()) . '</small><br><br>
         Comprueba que MySQL está activo en XAMPP y que la base de datos
         <strong>marenostrum</strong> existe.</p>');
}