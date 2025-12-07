<?php
// Configurar timezone do Brasil
date_default_timezone_set('America/Sao_Paulo');

header('Content-Type: application/json; charset=utf-8');

// Conexão com o banco
$host = 'localhost';
$dbname = 'aluguel_itens';
$username = 'root';
$password = 'joao01';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Receber dados do front-end
    $data = json_decode(file_get_contents("php://input"), true);

    // Validar campos obrigatórios
    if (
        !isset($data['nome']) || !isset($data['categoria']) ||
        !isset($data['preco']) || !isset($data['status']) ||
        !isset($data['avaliacao']) || !isset($data['descricao']) ||
        !isset($data['imagem'])
    ) {
        echo json_encode(['success' => false, 'message' => 'Campos obrigatórios ausentes']);
        exit;
    }

    // Preparar caminho da imagem - aceitar URLs ou caminhos locais sem modificar
    $imagem = $data['imagem'];
    // Se for uma URL completa (http/https) ou começar com /, deixa como está
    // Caso contrário, assume que é um caminho local e não modifica

    // Inserir no banco com os nomes corretos das colunas
    $sql = "INSERT INTO produtos (nome, categoria, preco, periodo, status, avaliacao, descricao, imagem, quant_comentarios)
            VALUES (:nome, :categoria, :preco, :periodo, :status, :avaliacao, :descricao, :imagem, :quant_comentarios)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome' => $data['nome'],
        ':categoria' => $data['categoria'],
        ':preco' => (float)$data['preco'],
        ':periodo' => $data['periodo'] ?? 'dia',
        ':status' => $data['status'],
        ':avaliacao' => (float)$data['avaliacao'],
        ':descricao' => $data['descricao'],
        ':imagem' => $imagem,
        ':quant_comentarios' => 0,
        // ':criado_em' => date('Y-m-d H:i:s')
    ]);

    echo json_encode(['success' => true, 'message' => 'Produto inserido com sucesso']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
}
?>
