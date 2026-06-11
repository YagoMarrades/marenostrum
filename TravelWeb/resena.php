<?php
// ============================================================
//  resena.php — Dejar reseña de un viaje
//  TravelWeb/resena.php
// ============================================================

session_start();

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/models/resenamodel.php';
require_once __DIR__ . '/controllers/resenacontroller.php';

$ctrl = new ResenaController($pdo);
$ctrl->manejarPeticion();

require __DIR__ . '/views/resenaview.php';
