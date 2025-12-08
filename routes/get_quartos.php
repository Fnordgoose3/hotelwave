<?php
// routes/get_quartos.php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

$stmt = $pdo->query('SELECT id, numero, tipo, capacidade, preco, status FROM quartos ORDER BY numero ASC');
$quartos = $stmt->fetchAll();
json_response(['quartos' => $quartos]);
?>

<?php
// routes/get_quartos.php
$stmt = $pdo->query('SELECT id, numero, tipo, capacidade, preco, status FROM quartos ORDER BY numero ASC');
$quartos = $stmt->fetchAll();
json_response(['quartos' => $quartos]);
?>
