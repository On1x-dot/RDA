<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$conn = new mysqli('mysql', 'finanzas', 'fin123', 'finanzas_db');

if ($conn->connect_error) {
    echo json_encode(['error' => $conn->connect_error]);
    exit;
}

$q = $_GET['q'] ?? '';

$queries = [
    'balance' => "SELECT tipo, SUM(monto) AS total
                  FROM transacciones GROUP BY tipo",

    'por_mes' => "SELECT MONTH(fecha) AS mes, tipo, SUM(monto) AS total
                  FROM transacciones GROUP BY mes, tipo ORDER BY mes",

    'top_clientes' => "SELECT c.nombre, cu.tipo, cu.saldo
                       FROM clientes c JOIN cuentas cu ON c.id = cu.cliente_id
                       ORDER BY cu.saldo DESC LIMIT 5",

    'por_categoria' => "SELECT categoria, SUM(monto) AS total
                        FROM transacciones WHERE tipo = 'egreso'
                        GROUP BY categoria ORDER BY total DESC",
];

if (array_key_exists($q, $queries)) {
    $result = $conn->query($queries[$q]);
    $data = [];
    while ($row = $result->fetch_assoc()) $data[] = $row;
    echo json_encode($data);
} else {
    echo json_encode(['error' => 'query no valida']);
}
?>