<?php
// routes/post_reserva.php
$input = get_json_input();
if (!$input || !isset($input['usuario_id']) || !isset($input['quarto_id']) || !isset($input['data_checkin']) || !isset($input['data_checkout'])) {
    json_response(['error' => 'usuario_id, quarto_id, data_checkin e data_checkout são obrigatórios.'], 400);
}
$usuario_id = (int)$input['usuario_id'];
$quarto_id = (int)$input['quarto_id'];
$checkin = $input['data_checkin'];
$checkout = $input['data_checkout'];
$quantidade = isset($input['quantidade_hospedes']) ? (int)$input['quantidade_hospedes'] : 1;

// validate date format basic
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $checkin) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $checkout)) {
    json_response(['error' => 'Formato de data inválido. Use YYYY-MM-DD'], 400);
}
if ($checkin >= $checkout) {
    json_response(['error' => 'data_checkin deve ser anterior a data_checkout'], 400);
}

// check availability: no overlapping confirmed/checkin reservations for the same room
$stmt = $pdo->prepare('SELECT COUNT(*) AS cnt FROM reservas WHERE quarto_id = ? AND status IN (\'confirmada\', \'checkin\') AND NOT (data_checkout <= ? OR data_checkin >= ?)');
$stmt->execute([$quarto_id, $checkin, $checkout]);
$row = $stmt->fetch();
if ($row && $row['cnt'] > 0) {
    json_response(['error' => 'Quarto indisponível no período informado.'], 400);
}

// insert reservation
try {
    $stmt = $pdo->prepare('INSERT INTO reservas (usuario_id, quarto_id, data_checkin, data_checkout, quantidade_hospedes) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$usuario_id, $quarto_id, $checkin, $checkout, $quantidade]);
    $id = $pdo->lastInsertId();
    json_response(['message' => 'Reserva criada', 'reserva_id' => $id], 201);
} catch (PDOException $e) {
    json_response(['error' => 'Erro ao criar reserva: ' . $e->getMessage()], 500);
}
?>