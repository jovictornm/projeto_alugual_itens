<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$servername = "localhost";
$username = "root";
$password = "joao01";
$database = "aluguel_itens";

try {
    $conn = new PDO(
        "mysql:host=$servername;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    // Query SEM conversão - retorna strings mesmo
    $sql = "SELECT id, nome, categoria, preco, periodo, status, descricao, imagem, avaliacao, quant_comentarios FROM produtos ORDER BY id";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // CONVERSÃO AGRESSIVA - cria novo array com tipos corretos
    $resultado = [];
    foreach ($produtos as $p) {
        $resultado[] = [
            'id' => intval($p['id']),
            'nome' => strval($p['nome']),
            'categoria' => strval($p['categoria']),
            'preco' => (float)$p['preco'],  // Força float
            'periodo' => strval($p['periodo']),
            'status' => strval($p['status']),
            'descricao' => strval($p['descricao']),
            'imagem' => strval($p['imagem']),
            'avaliacao' => (float)$p['avaliacao'],  // Força float
            'quant_comentarios' => intval($p['quant_comentarios'])
        ];
    }
    
    http_response_code(200);
    // Encoding JSON que FORÇA números
    $json = json_encode($resultado, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);
    echo $json;
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}

$conn = null;
?>
