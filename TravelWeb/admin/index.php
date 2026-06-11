<?php
// ============================================================
//  admin/index.php — Panel de administración
// ============================================================
session_start();

// Solo admins (es_admin = 1)
if (!isset($_SESSION['usuario']) || empty($_SESSION['es_admin'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/models/adminmodel.php';
require_once __DIR__ . '/controllers/admincontroller.php';

$ctrl = new AdminController($pdo);
$ctrl->manejarPeticion();

require __DIR__ . '/views/adminview.php';
