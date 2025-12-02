<?php
// routes/post_checkout.php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) json_response(['error' => 'id da reserva é obrigatório.'], 400);

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('UPDATE reservas SET status = \'checkout\' WHERE id = ?');
    $stmt->execute([$id]);

    // set quarto status to 'livre'
    $stmt2 = $pdo->prepare('UPDATE quartos q JOIN reservas r ON q.id = r.quarto_id SET q.status = \'livre\' WHERE r.id = ?');
    $stmt2->execute([$id]);

    $pdo->commit();
    json_response(['message' => 'Check-out realizado.']);
} catch (PDOException $e) {
    $pdo->rollBack();
    json_response(['error' => 'Erro ao realizar check-out: ' . $e->getMessage()], 500);
}
?>