<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

// Verificar se usuario_id foi enviado via GET
if (!isset($_GET['usuario_id'])) {
    json_response(['error' => 'usuario_id é obrigatório.'], 400);
}

$usuario_id = (int)$_GET['usuario_id'];

try {
    $sql = "SELECT 
                r.id,
                q.numero AS quarto,               -- nome do campo que o front espera
                r.data_checkin,
                r.data_checkout,
                r.quantidade_hospedes,
                r.status
            FROM reservas r
            JOIN quartos q ON r.quarto_id = q.id
            WHERE r.usuario_id = ?
            ORDER BY r.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usuario_id]);

    $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    json_response(['reservas' => $reservas]);

} catch (PDOException $e) {
    error_log($e->getMessage());
    json_response(['error' => 'Erro ao carregar reservas.'], 500);
}
