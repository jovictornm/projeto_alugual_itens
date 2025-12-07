<?php
header('Content-Type: application/json; charset=utf-8');

$servername = "localhost";
$username = "root";
$password = "joao01";
$database = "aluguel_itens";

try {
    $conn = new PDO(
        "mysql:host=$servername;dbname=$database;charset=utf8mb4",
        $username,
        $password
    );
    
    $sql = "SELECT * FROM produtos LIMIT 1";
    $result = $conn->query($sql);
    $produto = $result->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'debug' => 'Dados brutos do banco',
        'produto' => $produto,
        'tipos' => [
            'id' => gettype($produto['id']),
            'preco' => gettype($produto['preco']),
            'avaliacao' => gettype($produto['avaliacao']),
            'quant_comentarios' => gettype($produto['quant_comentarios'])
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
?>
