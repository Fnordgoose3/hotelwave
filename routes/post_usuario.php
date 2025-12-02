<?php
// routes/post_usuario.php
$input = get_json_input();
if (!$input || !isset($input['nome']) || !isset($input['email']) || !isset($input['senha'])) {
    json_response(['error' => 'nome, email e senha são obrigatórios.'], 400);
}
$nome = $input['nome'];
$email = $input['email'];
$senha = $input['senha'];
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash) VALUES (?, ?, ?)');
    $stmt->execute([$nome, $email, $senha_hash]);
    $id = $pdo->lastInsertId();
    json_response(['message' => 'Usuário criado', 'id' => $id], 201);
} catch (PDOException $e) {
    json_response(['error' => 'Erro ao criar usuário: ' . $e->getMessage()], 500);
}
?>