<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Trata requisições preflight (CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once 'conexao.php';

$metodo = $_SERVER['REQUEST_METHOD'];
$dados = json_decode(file_get_contents('php://input'), true) ?? [];

// Listas de valores válidos
$prioridadesValidas = ['baixa', 'media', 'alta'];
$statusValidos = ['aberto', 'em andamento', 'concluido'];

// Função auxiliar para padronizar o retorno JSON
function responder(int $codigoHttp, array $payload): void {
    http_response_code($codigoHttp);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

switch ($metodo) {

    // ==========================================
    // GET: Listar todos os chamados (ou por ID)
    // ==========================================
    case 'GET':
        try {
            if (isset($_GET['id']) && is_numeric($_GET['id'])) {
                $stmt = $pdo->prepare('SELECT * FROM chamados WHERE id = :id');
                $stmt->execute([':id' => (int) $_GET['id']]);
                $chamado = $stmt->fetch();

                if (!$chamado) {
                    responder(404, ['erro' => true, 'mensagem' => 'Chamado não encontrado.']);
                }

                responder(200, ['erro' => false, 'dados' => $chamado]);
            }

            $stmt = $pdo->query('SELECT * FROM chamados ORDER BY id DESC');
            $chamados = $stmt->fetchAll();

            responder(200, [
                'erro' => false,
                'total' => count($chamados),
                'dados' => $chamados
            ]);
        } catch (PDOException $e) {
            responder(500, ['erro' => true, 'mensagem' => 'Erro ao consultar chamados: ' . $e->getMessage()]);
        }
        break;

    // ==========================================
    // POST: Cadastrar um novo chamado
    // ==========================================
    case 'POST':
        $equipamento = trim($dados['equipamento'] ?? '');
        $setor       = trim($dados['setor'] ?? '');
        $descricao   = trim($dados['descricao'] ?? '');
        $prioridade  = strtolower(trim($dados['prioridade'] ?? ''));
        $status      = strtolower(trim($dados['status'] ?? 'aberto'));

        // Validação de campos obrigatórios
        if ($equipamento === '' || $setor === '' || $descricao === '' || $prioridade === '') {
            responder(400, [
                'erro' => true,
                'mensagem' => 'Os campos equipamento, setor, descricao e prioridade são obrigatórios.'
            ]);
        }

        // Validação de domínio (prioridade e status)
        if (!in_array($prioridade, $prioridadesValidas, true)) {
            responder(400, [
                'erro' => true,
                'mensagem' => 'Prioridade inválida. Valores aceitos: baixa, media ou alta.'
            ]);
        }

        if (!in_array($status, $statusValidos, true)) {
            responder(400, [
                'erro' => true,
                'mensagem' => 'Status inválido. Valores aceitos: aberto, em andamento ou concluido.'
            ]);
        }

        try {
            $sql = 'INSERT INTO chamados (equipamento, setor, descricao, prioridade, status)
                    VALUES (:equipamento, :setor, :descricao, :prioridade, :status)
                    RETURNING id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':equipamento' => $equipamento,
                ':setor'       => $setor,
                ':descricao'   => $descricao,
                ':prioridade'  => $prioridade,
                ':status'      => $status
            ]);

            $novoId = $stmt->fetchColumn();

            responder(201, [
                'erro' => false,
                'mensagem' => 'Chamado cadastrado com sucesso.',
                'id' => $novoId
            ]);
        } catch (PDOException $e) {
            responder(500, ['erro' => true, 'mensagem' => 'Erro ao cadastrar chamado: ' . $e->getMessage()]);
        }
        break;

    // ==========================================
    // PUT: Atualizar um chamado pelo ID
    // ==========================================
    case 'PUT':
        $id          = $dados['id'] ?? $_GET['id'] ?? null;
        $equipamento = trim($dados['equipamento'] ?? '');
        $setor       = trim($dados['setor'] ?? '');
        $descricao   = trim($dados['descricao'] ?? '');
        $prioridade  = strtolower(trim($dados['prioridade'] ?? ''));
        $status      = strtolower(trim($dados['status'] ?? ''));

        if (!$id || !is_numeric($id)) {
            responder(400, ['erro' => true, 'mensagem' => 'O campo id é obrigatório para atualização.']);
        }

        if ($equipamento === '' || $setor === '' || $descricao === '' || $prioridade === '' || $status === '') {
            responder(400, [
                'erro' => true,
                'mensagem' => 'Todos os campos (id, equipamento, setor, descricao, prioridade e status) são obrigatórios.'
            ]);
        }

        if (!in_array($prioridade, $prioridadesValidas, true)) {
            responder(400, [
                'erro' => true,
                'mensagem' => 'Prioridade inválida. Valores aceitos: baixa, media ou alta.'
            ]);
        }

        if (!in_array($status, $statusValidos, true)) {
            responder(400, [
                'erro' => true,
                'mensagem' => 'Status inválido. Valores aceitos: aberto, em andamento ou concluido.'
            ]);
        }

        try {
            $sql = 'UPDATE chamados
                    SET equipamento = :equipamento,
                        setor = :setor,
                        descricao = :descricao,
                        prioridade = :prioridade,
                        status = :status
                    WHERE id = :id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':id'          => (int) $id,
                ':equipamento' => $equipamento,
                ':setor'       => $setor,
                ':descricao'   => $descricao,
                ':prioridade'  => $prioridade,
                ':status'      => $status
            ]);

            if ($stmt->rowCount() === 0) {
                responder(404, ['erro' => true, 'mensagem' => 'Chamado não encontrado ou nenhum dado alterado.']);
            }

            responder(200, [
                'erro' => false,
                'mensagem' => 'Chamado atualizado com sucesso.'
            ]);
        } catch (PDOException $e) {
            responder(500, ['erro' => true, 'mensagem' => 'Erro ao atualizar chamado: ' . $e->getMessage()]);
        }
        break;

    // ==========================================
    // DELETE: Excluir um chamado pelo ID
    // ==========================================
    case 'DELETE':
        $id = $dados['id'] ?? $_GET['id'] ?? null;

        if (!$id || !is_numeric($id)) {
            responder(400, ['erro' => true, 'mensagem' => 'O campo id é obrigatório para exclusão.']);
        }

        try {
            $stmt = $pdo->prepare('DELETE FROM chamados WHERE id = :id');
            $stmt->execute([':id' => (int) $id]);

            if ($stmt->rowCount() === 0) {
                responder(404, ['erro' => true, 'mensagem' => 'Chamado não encontrado.']);
            }

            responder(200, [
                'erro' => false,
                'mensagem' => 'Chamado excluído com sucesso.'
            ]);
        } catch (PDOException $e) {
            responder(500, ['erro' => true, 'mensagem' => 'Erro ao excluir chamado: ' . $e->getMessage()]);
        }
        break;

    default:
        responder(405, ['erro' => true, 'mensagem' => 'Método HTTP não permitido.']);
}