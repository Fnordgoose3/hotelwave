<?php
// routes/get_reservas_me.php
// For simplicity, client provides usuario_id as query param ?usuario_id=#
$usuario_id = isset($_GET['usuario_id']) ? (int)$_GET['usuario_id'] : 0;
if (!$usuario_id) json_response(['error' => 'usuario_id é obrigatório como parâmetro para este endpoint.'], 400);

$stmt = $pdo->prepare('SELECT r.*, q.numero, q.tipo FROM reservas r JOIN quartos q ON r.quarto_id = q.id WHERE r.usuario_id = ? ORDER BY r.data_checkin DESC');
$stmt->execute([$usuario_id]);
$reservas = $stmt->fetchAll();
json_response(['reservas' => $reservas]);
?>