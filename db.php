<?php
// db.php - conexão PDO para HotelWave

$host = '127.0.0.1';
$db   = 'hotelwave';
$user = 'hotelwave';           // usuário que criamos no MySQL
$pass = 'SenhaFortinha123!';   // MESMA senha usada no CREATE USER
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    // loga o erro no servidor
    error_log($e->getMessage());
    // resposta genérica
    echo json_encode(['error' => 'Erro ao conectar ao banco de dados.']);
    exit;
}
