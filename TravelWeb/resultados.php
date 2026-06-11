<?php
// ============================================================
//  resultados.php — Página de resultados de búsqueda
//  TravelWeb/resultados.php
// ============================================================

session_start();

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/models/resultadosmodel.php';
require_once __DIR__ . '/controllers/resultadoscontroller.php';

$ctrl = new ResultadosController($pdo);
$ctrl->manejarPeticion();

require __DIR__ . '/views/resultadosview.php';
