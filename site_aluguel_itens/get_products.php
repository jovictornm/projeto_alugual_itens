<?php
// Configurar headers ANTES de qualquer output
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Se for uma requisição OPTIONS, retorna 200 OK
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Variável para debug
$debug = [];

try {
    $debug['step'] = 'Iniciando conexão com banco de dados';
    
    // Configurações do banco de dados
    $servername = "localhost";
    $username = "root";
    $password = "joao01";
    $database = "aluguel_itens";
    
    $debug['config'] = [
        'host' => $servername,
        'database' => $database,
        'user' => $username
    ];
    
    // Conectar ao banco
    $conn = new PDO(
        "mysql:host=$servername;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    
    $debug['step'] = 'Conexão estabelecida com sucesso';
    
    // Verificar se tabela existe
    $checkTable = $conn->query("SHOW TABLES LIKE 'produtos'");
    if ($checkTable->rowCount() === 0) {
        throw new Exception('Tabela "produtos" não encontrada');
    }
    
    $debug['step'] = 'Tabela "produtos" encontrada';
    
    // Query para buscar todos os produtos
    $sql = "SELECT 
                id,
                nome,
                categoria,
                preco,
                periodo,
                status,
                descricao,
                imagem,
                avaliacao,
                quant_comentarios
            FROM produtos
            ORDER BY id";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $debug['step'] = 'Produtos recuperados do banco';
    $debug['total_produtos'] = count($produtos);
    
    // CONVERSÃO CRÍTICA: Força tipos corretos para evitar NaN no JavaScript
    // PDO retorna DECIMAL como string, precisa converter explicitamente
    foreach ($produtos as &$produto) {
        // Conversão explícita de tipos
        $produto['id'] = (int)$produto['id'];
        $produto['preco'] = floatval($produto['preco']); // Converte "89.00" → 89.0
        $produto['avaliacao'] = floatval($produto['avaliacao']); // Converte "4.8" → 4.8
        $produto['quant_comentarios'] = (int)$produto['quant_comentarios'];
        
        // Garante que strings continuam strings
        $produto['nome'] = (string)$produto['nome'];
        $produto['categoria'] = (string)$produto['categoria'];
        $produto['periodo'] = (string)$produto['periodo'];
        $produto['status'] = (string)$produto['status'];
        $produto['descricao'] = (string)$produto['descricao'];
        $produto['imagem'] = (string)$produto['imagem'];
    }
    
    // Retorna JSON com flag para manter números como números
    echo json_encode($produtos, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);
    
} catch(PDOException $e) {
    http_response_code(500);
    $debug['error_type'] = 'PDOException';
    $debug['error_message'] = $e->getMessage();
    $debug['error_code'] = $e->getCode();
    
    echo json_encode([
        'error' => 'Erro ao conectar ao banco de dados',
        'message' => $e->getMessage(),
        'code' => $e->getCode(),
        'debug' => $debug
    ], JSON_UNESCAPED_UNICODE);
    
} catch(Exception $e) {
    http_response_code(500);
    $debug['error_type'] = 'Exception';
    $debug['error_message'] = $e->getMessage();
    
    echo json_encode([
        'error' => 'Erro geral',
        'message' => $e->getMessage(),
        'debug' => $debug
    ], JSON_UNESCAPED_UNICODE);
}

if (isset($conn)) {
    $conn = null;
}
?>
