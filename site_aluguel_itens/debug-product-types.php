<?php
header('Content-Type: application/json; charset=utf-8');

// Debug completo dos dados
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
    
    // Primeiro, vê estrutura da tabela
    $sql_info = "DESCRIBE produtos";
    $stmt_info = $conn->query($sql_info);
    $columns = $stmt_info->fetchAll(PDO::FETCH_ASSOC);
    
    // Depois, busca um produto
    $sql = "SELECT * FROM produtos LIMIT 1";
    $result = $conn->query($sql);
    $produto = $result->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'status' => 'OK',
        'colunas_da_tabela' => $columns,
        'primeiro_produto_bruto' => $produto,
        'tipos_php' => [
            'id' => [
                'valor' => $produto['id'],
                'tipo' => gettype($produto['id']),
                'eh_numerico' => is_numeric($produto['id'])
            ],
            'preco' => [
                'valor' => $produto['preco'],
                'tipo' => gettype($produto['preco']),
                'eh_numerico' => is_numeric($produto['preco']),
                'como_float' => (float)$produto['preco']
            ],
            'avaliacao' => [
                'valor' => $produto['avaliacao'],
                'tipo' => gettype($produto['avaliacao']),
                'eh_numerico' => is_numeric($produto['avaliacao']),
                'como_float' => (float)$produto['avaliacao']
            ],
            'quant_comentarios' => [
                'valor' => $produto['quant_comentarios'],
                'tipo' => gettype($produto['quant_comentarios']),
                'eh_numerico' => is_numeric($produto['quant_comentarios']),
                'como_int' => (int)$produto['quant_comentarios']
            ]
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    
} catch(Exception $e) {
    echo json_encode([
        'error' => $e->getMessage()
    ]);
}
?>
