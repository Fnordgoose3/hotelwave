<?php
// index.php - simple router
require 'db.php';
require 'helpers.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Basic routing (strip potential base path)
$endpoint = $path;

// Routes
if ($endpoint === '/api/quartos' && $method === 'GET') {
    require 'routes/get_quartos.php';
} elseif (preg_match('#^/api/quartos/([0-9]+)$#', $endpoint, $m) && $method === 'GET') {
    $_GET['id'] = $m[1];
    require 'routes/get_quarto.php';
} elseif ($endpoint === '/api/login' && $method === 'POST') {
    require 'routes/post_login.php';
} elseif ($endpoint === '/api/usuarios' && $method === 'POST') {
    require 'routes/post_usuario.php';
} elseif ($endpoint === '/api/reservas' && $method === 'POST') {
    require 'routes/post_reserva.php';
} elseif ($endpoint === '/api/reservas/me' && $method === 'GET') {
    require 'routes/get_reservas_me.php';
} elseif (preg_match('#^/api/reservas/([0-9]+)/checkin$#', $endpoint, $m) && $method === 'POST') {
    $_GET['id'] = $m[1];
    require 'routes/post_checkin.php';
} elseif (preg_match('#^/api/reservas/([0-9]+)/checkout$#', $endpoint, $m) && $method === 'POST') {
    $_GET['id'] = $m[1];
    require 'routes/post_checkout.php';
} elseif ($endpoint === '/api/export/reservas' && $method === 'GET') {
    require 'routes/export_reservas.php';
} else {
    json_response(['message' => 'HotelWave API - endpoints: GET /api/quartos, GET /api/quartos/{id}, POST /api/login, POST /api/usuarios, POST /api/reservas, GET /api/reservas/me, POST /api/reservas/{id}/checkin, POST /api/reservas/{id}/checkout, GET /api/export/reservas'], 200);
}
?>