<?php
// ============================================================
//  index.php — Punto de entrada
//  TravelWeb/index.php
// ============================================================

session_start();

require_once __DIR__ . '/db_connect.php';                  // → $pdo
require_once __DIR__ . '/models/menumodel.php';            // → class MenuModel
require_once __DIR__ . '/controllers/menucontroller.php';  // → class MenuController

$ctrl = new MenuController($pdo);
$ctrl->manejarPeticion();

require __DIR__ . '/views/menuview.php';
