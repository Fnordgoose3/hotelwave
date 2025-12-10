<?php
// routes/get_reservas_me.php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['error' => 'Método não permitido, use GET.'], 405);
}

if (!isset($_GET['usuario_id'])) {
    json_response(['error' => 'usuario_id é obrigatório.'], 400);
}

$usuario_id = (int)$_GET['usuario_id'];

try {
    $sql = "SELECT 
                r.id,
                q.numero AS quarto,
                r.quarto_id,
                r.data_checkin,
                r.data_checkout,
                r.quantidade_hospedes,
                r.status
            FROM reservas r
            LEFT JOIN quartos q ON r.quarto_id = q.id
            WHERE r.usuario_id = ?
            ORDER BY r.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usuario_id]);
    $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    json_response(['reservas' => $reservas]);
} catch (PDOException $e) {
    error_log('get_reservas_me error: ' . $e->getMessage());
    json_response(['error' => 'Erro ao carregar reservas.'], 500);
}
