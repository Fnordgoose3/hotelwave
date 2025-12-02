<?php
// routes/get_quarto.php
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT id, numero, tipo, capacidade, preco, status FROM quartos WHERE id = ?');
$stmt->execute([$id]);
$quarto = $stmt->fetch();
if (!$quarto) json_response(['error' => 'Quarto não encontrado'], 404);
json_response(['quarto' => $quarto]);
?>