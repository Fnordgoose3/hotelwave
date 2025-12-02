<?php
// routes/post_checkin.php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) json_response(['error' => 'id da reserva é obrigatório.'], 400);

// mark reservation as checkin and update room status
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('UPDATE reservas SET status = \'checkin\' WHERE id = ?');
    $stmt->execute([$id]);

    // set quarto status to 'ocupado'
    $stmt2 = $pdo->prepare('UPDATE quartos q JOIN reservas r ON q.id = r.quarto_id SET q.status = \'ocupado\' WHERE r.id = ?');
    $stmt2->execute([$id]);

    $pdo->commit();
    json_response(['message' => 'Check-in realizado.']);
} catch (PDOException $e) {
    $pdo->rollBack();
    json_response(['error' => 'Erro ao realizar check-in: ' . $e->getMessage()], 500);
}
?>