<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function responder(int $status, array $dados): never {
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(405, ['erro' => 'Método não permitido.']);
}

$token = (string)($_POST['csrf'] ?? '');
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    responder(403, ['erro' => 'Sessão expirada. Atualize a página e tente novamente.']);
}

$nome = trim((string)($_POST['name'] ?? ''));
$telefone = trim((string)($_POST['phone'] ?? ''));
$cidade = trim((string)($_POST['city'] ?? ''));
$produto = trim((string)($_POST['product'] ?? ''));
$mensagem = trim((string)($_POST['message'] ?? ''));

if ($nome === '' || $telefone === '' || $cidade === '' || $produto === '') {
    responder(422, ['erro' => 'Preencha todos os campos obrigatórios.']);
}
if (mb_strlen($nome) > 150 || mb_strlen($telefone) > 25 || mb_strlen($cidade) > 100 || mb_strlen($produto) > 100 || mb_strlen($mensagem) > 3000) {
    responder(422, ['erro' => 'Um dos campos ultrapassou o limite permitido.']);
}

$produtosPermitidos = ['Automóvel','Motocicleta','Vida','Residencial','Empresarial','Saúde','Rural / Agronegócio','Outros'];
if (!in_array($produto, $produtosPermitidos, true)) {
    responder(422, ['erro' => 'Selecione um tipo de seguro válido.']);
}

try {
    $stmt = db()->prepare("INSERT INTO cotacoes (nome, telefone, cidade, produto, mensagem) VALUES (:nome, :telefone, :cidade, :produto, :mensagem)");
    $stmt->execute([
        'nome' => $nome,
        'telefone' => $telefone,
        'cidade' => $cidade,
        'produto' => $produto,
        'mensagem' => $mensagem
    ]);
    responder(200, ['sucesso' => true]);
} catch (Throwable $e) {
    error_log('Falha ao salvar cotação: ' . $e->getMessage());
    responder(500, ['erro' => 'Não foi possível registrar sua solicitação. Tente novamente ou fale com a GERMAX pelo WhatsApp.']);
}
