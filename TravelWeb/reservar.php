<?php
// ============================================================
//  reservar.php — Reservar viaje / Mis reservas
//  TravelWeb/reservar.php
// ============================================================

session_start();

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/models/reservamodel.php';
require_once __DIR__ . '/controllers/reservacontroller.php';

$ctrl = new ReservaController($pdo);
$ctrl->manejarPeticion();

require __DIR__ . '/views/reservaview.php';
