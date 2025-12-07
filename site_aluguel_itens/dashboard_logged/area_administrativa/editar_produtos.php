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

    // Receber dados - pode ser JSON ou FormData
    $data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

    // Validar ID
    if (!isset($data['id']) || !is_numeric($data['id'])) {
        echo json_encode(['success' => false, 'message' => 'ID do produto inválido']);
        exit;
    }

    $id = (int)$data['id'];

    // AÇÃO: EDITAR PRODUTO
    if (isset($data['action']) && $data['action'] === 'edit') {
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

        // Preparar dados
        $nome = $data['nome'];
        $categoria = $data['categoria'];
        $preco = (float)$data['preco'];
        $status = $data['status'];
        $avaliacao = (float)$data['avaliacao'];
        $descricao = $data['descricao'];
        $imagem = $data['imagem'];

        // Validar preço
        if ($preco <= 0) {
            echo json_encode(['success' => false, 'message' => 'Preço deve ser maior que zero']);
            exit;
        }

        // Atualizar produto
        $sql = "UPDATE produtos SET 
                nome = :nome,
                categoria = :categoria,
                preco = :preco,
                status = :status,
                avaliacao = :avaliacao,
                descricao = :descricao,
                imagem = :imagem
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $nome,
            ':categoria' => $categoria,
            ':preco' => $preco,
            ':status' => $status,
            ':avaliacao' => $avaliacao,
            ':descricao' => $descricao,
            ':imagem' => $imagem,
            ':id' => $id
        ]);

        // Verificar se atualizou
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Produto atualizado com sucesso']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Nenhuma alteração foi feita']);
        }
    }
    // AÇÃO: DELETAR PRODUTO
    elseif (isset($data['action']) && $data['action'] === 'delete') {
        // Deletar produto
        $sql = "DELETE FROM produtos WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        // Verificar se deletou
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Produto deletado com sucesso']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Produto não encontrado']);
        }
    }
    // Se não especificar ação, assume que é para editar (compatibilidade com código antigo)
    else {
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

        // Preparar dados
        $nome = $data['nome'];
        $categoria = $data['categoria'];
        $preco = (float)$data['preco'];
        $status = $data['status'];
        $avaliacao = (float)$data['avaliacao'];
        $descricao = $data['descricao'];
        $imagem = $data['imagem'];

        // Validar preço
        if ($preco <= 0) {
            echo json_encode(['success' => false, 'message' => 'Preço deve ser maior que zero']);
            exit;
        }

        // Atualizar produto
        $sql = "UPDATE produtos SET 
                nome = :nome,
                categoria = :categoria,
                preco = :preco,
                status = :status,
                avaliacao = :avaliacao,
                descricao = :descricao,
                imagem = :imagem
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $nome,
            ':categoria' => $categoria,
            ':preco' => $preco,
            ':status' => $status,
            ':avaliacao' => $avaliacao,
            ':descricao' => $descricao,
            ':imagem' => $imagem,
            ':id' => $id
        ]);

        // Verificar se atualizou
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Produto atualizado com sucesso']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Nenhuma alteração foi feita']);
        }
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
}
?>
