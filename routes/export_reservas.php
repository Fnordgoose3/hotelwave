<?php
// routes/export_reservas.php
// optional filter ?data=YYYY-MM-DD
$date = isset($_GET['data']) ? $_GET['data'] : null;

$sql = 'SELECT r.id, u.nome AS usuario, q.numero AS quarto, r.data_checkin, r.data_checkout, r.quantidade_hospedes, r.status FROM reservas r JOIN usuarios u ON r.usuario_id = u.id JOIN quartos q ON r.quarto_id = q.id';
$params = [];
if ($date) {
    $sql .= ' WHERE r.data_checkin <= ? AND r.data_checkout >= ?';
    $params = [$date, $date];
}
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// generate CSV in-memory
$fp = fopen('php://memory', 'r+');
fputcsv($fp, ['id','usuario','quarto','data_checkin','data_checkout','quantidade_hospedes','status']);
foreach ($rows as $r) {
    fputcsv($fp, [$r['id'],$r['usuario'],$r['quarto'],$r['data_checkin'],$r['data_checkout'],$r['quantidade_hospedes'],$r['status']]);
}
rewind($fp);
$csv = stream_get_contents($fp);
fclose($fp);

// return as file download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="reservas_export.csv"');
echo $csv;
exit;
?>