<?php
// routes/post_login.php
$input = get_json_input();
if (!$input || !isset($input['email']) || !isset($input['senha'])) {
    json_response(['error' => 'Email e senha são obrigatórios.'], 400);
}
$email = $input['email'];
$senha = $input['senha'];

$stmt = $pdo->prepare('SELECT id, nome, email, senha_hash, papel FROM usuarios WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();
if (!$user) json_response(['error' => 'Usuário não encontrado.'], 404);

$valid = password_verify($senha, $user['senha_hash']);
if (!$valid) json_response(['error' => 'Credenciais inválidas.'], 401);

unset($user['senha_hash']);
json_response(['user' => $user]);
?>