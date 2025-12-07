<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Conexão com o banco
$host = 'localhost';
$dbname = 'aluguel_itens';
$username = 'root';
$password = 'joao01';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Buscar todos os produtos
    $sql = "SELECT * FROM produtos ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Formatar os produtos com tipos corretos
    $produtosFormatados = [];
    foreach ($produtos as $produto) {
        // Ajustar caminho da imagem - de ./img/... para /img/...
        $imagem = $produto['imagem'];
        if (strpos($imagem, './img/') === 0) {
            $imagem = str_replace('./img/', '/img/', $imagem);
        }
        
        $produtosFormatados[] = [
            'id' => (int)$produto['id'],
            'nome' => (string)$produto['nome'],
            'categoria' => (string)$produto['categoria'],
            'preco' => (float)$produto['preco'],
            'periodo' => (string)$produto['periodo'],
            'status' => (string)$produto['status'],
            'descricao' => (string)$produto['descricao'],
            'imagem' => (string)$imagem,
            'avaliacao' => (float)$produto['avaliacao'],
            'quant_comentarios' => (int)$produto['quant_comentarios']
        ];
    }
    
    echo json_encode($produtosFormatados, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);
} catch (PDOException $e) {
    echo json_encode(['erro' => $e->getMessage()]);
}
?>
