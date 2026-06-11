<?php
// ============================================================
//  login.php — Acceso y registro de clientes
//  TravelWeb/login.php
// ============================================================

session_start();

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/models/authmodel.php';
require_once __DIR__ . '/controllers/authcontroller.php';

$ctrl = new AuthController($pdo);
$ctrl->manejarPeticion();   // redirige si ya hay sesión activa

require __DIR__ . '/views/authview.php';
