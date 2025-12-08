<?php
// routes/post_reserva.php
// Criação de reserva via JSON (usado pelo front da Etapa 3)

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

// Lê o corpo da requisição (JSON)
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    json_response(['error' => 'Payload inválido (JSON esperado).'], 400);
}

// Campos esperados
$usuario_id          = isset($data['usuario_id']) ? (int)$data['usuario_id'] : null;
$quarto_id           = isset($data['quarto_id']) ? (int)$data['quarto_id'] : null;
$data_checkin        = $data['data_checkin']  ?? null;
$data_checkout       = $data['data_checkout'] ?? null;
$quantidade_hospedes = isset($data['quantidade_hospedes']) ? (int)$data['quantidade_hospedes'] : 1;

// Validações básicas
$erros = [];

if (!$usuario_id) {
    $erros[] = 'usuario_id obrigatório.';
}
if (!$quarto_id) {
    $erros[] = 'quarto_id obrigatório.';
}
if (!$data_checkin) {
    $erros[] = 'data_checkin obrigatória.';
}
if (!$data_checkout) {
    $erros[] = 'data_checkout obrigatória.';
}
if ($data_checkin && $data_checkout && $data_checkin > $data_checkout) {
    $erros[] = 'data_checkin não pode ser maior que data_checkout.';
}
if ($quantidade_hospedes < 1) {
    $erros[] = 'quantidade_hospedes deve ser pelo menos 1.';
}

if (!empty($erros)) {
    json_response(['error' => 'Dados inválidos.', 'detalhes' => $erros], 422);
}

// Opcional: verificar se quarto existe
try {
    $stmt = $pdo->prepare('SELECT id FROM quartos WHERE id = ?');
    $stmt->execute([$quarto_id]);
    if (!$stmt->fetch()) {
        json_response(['error' => 'Quarto não encontrado.'], 404);
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    json_response(['error' => 'Erro ao verificar quarto.'], 500);
}

// Criar reserva
try {
    $sql = "INSERT INTO reservas
        (usuario_id, quarto_id, data_checkin, data_checkout, quantidade_hospedes, status)
        VALUES (:usuario_id, :quarto_id, :data_checkin, :data_checkout, :quantidade_hospedes, :status)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':usuario_id'          => $usuario_id,
        ':quarto_id'           => $quarto_id,
        ':data_checkin'        => $data_checkin,
        ':data_checkout'       => $data_checkout,
        ':quantidade_hospedes' => $quantidade_hospedes,
        ':status'              => 'BOOKED',
    ]);

    $id = $pdo->lastInsertId();

    json_response([
        'message' => 'Reserva criada com sucesso.',
        'id'      => $id,
    ], 201);

} catch (PDOException $e) {
    error_log($e->getMessage());
    json_response(['error' => 'Erro ao criar reserva.'], 500);
}
