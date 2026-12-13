
<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

exigirAdmin();

$pdo = db();

/*
|--------------------------------------------------------------------------
| TABELA DE VENDAS
|--------------------------------------------------------------------------
| A tabela será criada automaticamente se ainda não existir.
*/

$pdo->exec("
    CREATE TABLE IF NOT EXISTS vendas (
        id BIGSERIAL PRIMARY KEY,
        cotacao_id BIGINT NULL,
        nome VARCHAR(150) NOT NULL,
        telefone VARCHAR(25) NOT NULL,
        cidade VARCHAR(100) NOT NULL,
        produto VARCHAR(100) NOT NULL,
        valor NUMERIC(12,2) NOT NULL DEFAULT 0,
        numero_apolice VARCHAR(100),
        status_contrato VARCHAR(30) NOT NULL DEFAULT 'Ativo',
        status_pagamento VARCHAR(30) NOT NULL DEFAULT 'Pendente',
        criado_em TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
    )
");

/*
|--------------------------------------------------------------------------
| PROTEÇÃO CSRF
|--------------------------------------------------------------------------
*/

if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}

function escapar($valor): string {
    return htmlspecialchars(
        (string)$valor,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function voltarPainel(string $mensagem): never {
    $_SESSION['painel_mensagem'] = $mensagem;
    header('Location: painel.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| AÇÕES DO ADMINISTRADOR
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = (string)($_POST['csrf'] ?? '');

    if (
        empty($_SESSION['admin_csrf']) ||
        !hash_equals($_SESSION['admin_csrf'], $token)
    ) {
        http_response_code(403);
        exit('Sessão expirada. Atualize a página e tente novamente.');
    }

    $acao = (string)($_POST['acao'] ?? '');

    // Atualizar situação de uma cotação
    if ($acao === 'atualizar_cotacao') {

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $status = (string)($_POST['status'] ?? '');

        $permitidos = [
            'Pendente',
            'Em atendimento',
            'Concluída'
        ];

        if ($id && in_array($status, $permitidos, true)) {

            $stmt = $pdo->prepare("
                UPDATE cotacoes
                SET status = :status
                WHERE id = :id
            ");

            $stmt->execute([
                'status' => $status,
                'id' => $id
            ]);

            voltarPainel('Cotação atualizada com sucesso.');
        }

        voltarPainel('Não foi possível atualizar a cotação.');
    }

    // Registrar uma venda
    if ($acao === 'criar_venda') {

        $nome = trim((string)($_POST['nome'] ?? ''));
        $telefone = trim((string)($_POST['telefone'] ?? ''));
        $cidade = trim((string)($_POST['cidade'] ?? ''));
        $produto = trim((string)($_POST['produto'] ?? ''));

        $valorTexto = str_replace(
            ',',
            '.',
            (string)($_POST['valor'] ?? '0')
        );

        $valor = is_numeric($valorTexto)
            ? (float)$valorTexto
            : -1;

        $apolice = trim(
            (string)($_POST['numero_apolice'] ?? '')
        );

        $statusContrato = (string)(
            $_POST['status_contrato'] ?? 'Ativo'
        );

        $statusPagamento = (string)(
            $_POST['status_pagamento'] ?? 'Pendente'
        );

        $permitidosContrato = [
            'Ativo',
            'Encerrado',
            'Cancelado'
        ];

        $permitidosPagamento = [
            'Pendente',
            'Pago',
            'Atrasado',
            'Cancelado'
        ];

        if (
            $nome === '' ||
            $telefone === '' ||
            $cidade === '' ||
            $produto === '' ||
            $valor < 0 ||
            !in_array($statusContrato, $permitidosContrato, true) ||
            !in_array($statusPagamento, $permitidosPagamento, true)
        ) {
            voltarPainel('Confira os dados da contratação.');
        }

        $cotacaoId = filter_var(
            $_POST['cotacao_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $cotacaoId = $cotacaoId ?: null;

        $stmt = $pdo->prepare("
            INSERT INTO vendas (
                cotacao_id,
                nome,
                telefone,
                cidade,
                produto,
                valor,
                numero_apolice,
                status_contrato,
                status_pagamento
            ) VALUES (
                :cotacao_id,
                :nome,
                :telefone,
                :cidade,
                :produto,
                :valor,
                :numero_apolice,
                :status_contrato,
                :status_pagamento
            )
        ");

        $stmt->execute([
            'cotacao_id' => $cotacaoId,
            'nome' => $nome,
            'telefone' => $telefone,
            'cidade' => $cidade,
            'produto' => $produto,
            'valor' => $valor,
            'numero_apolice' => $apolice,
            'status_contrato' => $statusContrato,
            'status_pagamento' => $statusPagamento
        ]);

        voltarPainel('Contratação registrada com sucesso.');
    }

    // Atualizar uma venda
    if ($acao === 'atualizar_venda') {

        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $pagamento = (string)(
            $_POST['status_pagamento'] ?? ''
        );

        $contrato = (string)(
            $_POST['status_contrato'] ?? ''
        );

        if (
            $id &&
            in_array($pagamento, [
                'Pendente',
                'Pago',
                'Atrasado',
                'Cancelado'
            ], true) &&
            in_array($contrato, [
                'Ativo',
                'Encerrado',
                'Cancelado'
            ], true)
        ) {

            $stmt = $pdo->prepare("
                UPDATE vendas
                SET status_pagamento = :pagamento,
                    status_contrato = :contrato
                WHERE id = :id
            ");

            $stmt->execute([
                'pagamento' => $pagamento,
                'contrato' => $contrato,
                'id' => $id
            ]);

            voltarPainel('Venda atualizada com sucesso.');
        }

        voltarPainel('Não foi possível atualizar a venda.');
    }

    voltarPainel('Ação não reconhecida.');
}

/*
|--------------------------------------------------------------------------
| INDICADORES
|--------------------------------------------------------------------------
*/

// Total de cotações
$totalCotacoes = (int)$pdo->query("
    SELECT COUNT(*) FROM cotacoes
")->fetchColumn();

// Cotações pendentes
$pendentes = (int)$pdo->query("
    SELECT COUNT(*)
    FROM cotacoes
    WHERE status = 'Pendente'
")->fetchColumn();

// Cotações em atendimento
$emAtendimento = (int)$pdo->query("
    SELECT COUNT(*)
    FROM cotacoes
    WHERE status = 'Em atendimento'
")->fetchColumn();

// Total de clientes distintos nas cotações e vendas
$totalClientes = (int)$pdo->query("
    SELECT COUNT(*)
    FROM (
        SELECT nome, telefone FROM cotacoes
        UNION
        SELECT nome, telefone FROM vendas
    ) AS clientes
")->fetchColumn();

// Contratos não cancelados
$totalVendas = (int)$pdo->query("
    SELECT COUNT(*)
    FROM vendas
    WHERE status_contrato <> 'Cancelado'
")->fetchColumn();

// Valores registrados como recebidos
$totalRecebido = (float)$pdo->query("
    SELECT COALESCE(SUM(valor), 0)
    FROM vendas
    WHERE status_pagamento = 'Pago'
      AND status_contrato <> 'Cancelado'
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| CONSULTAS
|--------------------------------------------------------------------------
*/

$cotacoes = $pdo->query("
    SELECT *
    FROM cotacoes
    ORDER BY criado_em DESC
    LIMIT 500
")->fetchAll();

$vendas = $pdo->query("
    SELECT *
    FROM vendas
    ORDER BY criado_em DESC
    LIMIT 500
")->fetchAll();

$clientes = $pdo->query("
    SELECT
        nome,
        telefone,
        cidade,
        MAX(criado_em) AS ultima_interacao
    FROM (
        SELECT nome, telefone, cidade, criado_em
        FROM cotacoes

        UNION ALL

        SELECT nome, telefone, cidade, criado_em
        FROM vendas
    ) AS pessoas
    GROUP BY nome, telefone, cidade
    ORDER BY ultima_interacao DESC
    LIMIT 500
")->fetchAll();

$mensagem = $_SESSION['painel_mensagem'] ?? '';
unset($_SESSION['painel_mensagem']);

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Painel Administrativo | GERMAX</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">

<style>

:root {
    --preto: #111;
    --dourado: #B78A3C;
    --marfim: #F6F2EA;
    --texto: #29251d;
    --cinza: #777;
    --branco: #fff;
}

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    background: #f3f0e9;
    color: var(--texto);
    font-family: Manrope, Arial, sans-serif;
}

.topo {
    background: var(--preto);
    color: white;
    padding: 18px 4%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    border-bottom: 3px solid var(--dourado);
}

.marca {
    display: flex;
    align-items: center;
    gap: 18px;
}

.marca img {
    width: 175px;
    height: auto;
}

.marca span {
    color: #dfbd7c;
    font-size: 11px;
    letter-spacing: .15em;
    font-weight: 800;
}

.topo-direita {
    color: #eee;
    font-size: 13px;
}

.topo-direita a {
    color: #e5c17b;
    text-decoration: none;
    margin-left: 18px;
}

main {
    width: min(1320px, 94%);
    margin: 35px auto;
}

.intro {
    display: flex;
    justify-content: space-between;
    align-items: end;
    flex-wrap: wrap;
    gap: 20px;
}

.etiqueta {
    color: #997237;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .17em;
}

h1 {
    font: 700 38px 'Cormorant Garamond', Georgia, serif;
    margin: 5px 0;
}

h2 {
    font: 700 27px 'Cormorant Garamond', Georgia, serif;
    margin: 0 0 5px;
}

.subtitulo {
    color: var(--cinza);
    font-size: 13px;
    margin: 0;
}

.menu {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin: 25px 0;
}

.menu a {
    background: white;
    border: 1px solid #e7dfd1;
    color: #332d22;
    padding: 11px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 800;
}

.menu a:hover {
    background: var(--preto);
    color: white;
}

.mensagem {
    background: #e3f3e5;
    color: #236337;
    border-radius: 7px;
    padding: 14px;
    margin: 18px 0;
    font-size: 13px;
}

.indicadores {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin: 25px 0;
}

.card {
    background: white;
    border: 1px solid #e9e3d8;
    border-radius: 10px;
    padding: 22px;
    box-shadow: 0 5px 20px #1b160b08;
}

.card small {
    color: var(--cinza);
    font-size: 12px;
}

.card strong {
    display: block;
    font-size: 29px;
    margin-top: 10px;
}

.card.destaque {
    border-top: 3px solid var(--dourado);
}

.card.valor strong {
    font-size: 24px;
}

.secao {
    background: white;
    border: 1px solid #e9e3d8;
    border-radius: 10px;
    padding: 24px;
    margin: 25px 0;
    box-shadow: 0 5px 20px #1b160b08;
    scroll-margin-top: 20px;
}

.secao-cabecalho {
    margin-bottom: 20px;
}

.secao-cabecalho p {
    font-size: 12px;
    color: var(--cinza);
}

.tabela-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

th {
    background: #171614;
    color: #e6c887;
    font-size: 10px;
    letter-spacing: .1em;
    text-transform: uppercase;
    text-align: left;
    padding: 14px 12px;
}

td {
    padding: 13px 12px;
    border-bottom: 1px solid #eee9e0;
    font-size: 12px;
    vertical-align: top;
}

td strong {
    font-size: 13px;
}

td small {
    display: block;
    color: var(--cinza);
    margin-top: 5px;
}

select,
input {
    padding: 10px;
    border: 1px solid #ddd5c8;
    border-radius: 5px;
    font: 12px Manrope, Arial;
    background: white;
    width: 100%;
}

button {
    cursor: pointer;
}

.botao {
    display: inline-block;
    border: 0;
    border-radius: 5px;
    padding: 10px 13px;
    background: var(--dourado);
    color: white;
    font: 800 11px Manrope;
    text-decoration: none;
}

.botao:hover {
    filter: brightness(.93);
}

.formulario-venda {
    background: #faf8f4;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 25px;
    border: 1px solid #eee6d8;
}

.campos {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin: 15px 0;
}

.campo label {
    display: block;
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 7px;
}

.vazio {
    text-align: center;
    color: #888;
    padding: 30px;
}

.status-form {
    min-width: 150px;
}

.rodape {
    text-align: center;
    padding: 30px;
    color: #888;
    font-size: 11px;
}

@media(max-width: 850px) {
    .indicadores {
        grid-template-columns: repeat(2, 1fr);
    }

    .campos {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 520px) {
    .indicadores,
    .campos {
        grid-template-columns: 1fr;
    }

    .marca img {
        width: 130px;
    }

    .secao {
        padding: 15px;
    }

    h1 {
        font-size: 30px;
    }
}

</style>
</head>

<body>

<header class="topo">

    <div class="marca">
        <img src="logo2.png" alt="GERMAX">
        <span>PAINEL ADMINISTRATIVO</span>
    </div>

    <div class="topo-direita">
        Olá, <?= escapar($_SESSION['admin_nome'] ?? 'Administrador') ?>
        <a href="sair.php">Sair ↗</a>
    </div>

</header>

<main>

    <section class="intro">
        <div>
            <div class="etiqueta">GESTÃO GERMAX</div>
            <h1>Painel administrativo</h1>
            <p class="subtitulo">
                Controle de clientes, cotações e seguros contratados.
            </p>
        </div>
    </section>

    <nav class="menu">
        <a href="#inicio">Visão geral</a>
        <a href="#clientes">Clientes</a>
        <a href="#cotacoes">Cotações</a>
        <a href="#vendas">Vendas e contratos</a>
    </nav>

    <?php if ($mensagem !== ''): ?>
        <div class="mensagem">
            <?= escapar($mensagem) ?>
        </div>
    <?php endif; ?>

    <section id="inicio">

        <div class="etiqueta">RESUMO DO SISTEMA</div>

        <div class="indicadores">

            <div class="card destaque">
                <small>Solicitações de cotação</small>
                <strong><?= $totalCotacoes ?></strong>
            </div>

            <div class="card">
                <small>Clientes cadastrados</small>
                <strong><?= $totalClientes ?></strong>
            </div>

            <div class="card">
                <small>Seguros contratados</small>
                <strong><?= $totalVendas ?></strong>
            </div>

            <div class="card">
                <small>Cotações pendentes</small>
                <strong><?= $pendentes ?></strong>
            </div>

            <div class="card">
                <small>Em atendimento</small>
                <strong><?= $emAtendimento ?></strong>
            </div>

            <div class="card valor destaque">
                <small>Valores registrados como recebidos</small>
                <strong>
                    R$ <?= number_format($totalRecebido, 2, ',', '.') ?>
                </strong>
            </div>

        </div>

    </section>

    <!-- CLIENTES -->

    <section class="secao" id="clientes">

        <div class="secao-cabecalho">
            <div class="etiqueta">CADASTROS</div>
            <h2>Clientes da GERMAX</h2>
            <p>
                Pessoas que enviaram cotações ou possuem contratações registradas.
            </p>
        </div>

        <div class="tabela-wrap">

            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Telefone</th>
                        <th>Cidade</th>
                        <th>Última interação</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!$clientes): ?>

                    <tr>
                        <td colspan="4" class="vazio">
                            Nenhum cliente registrado ainda.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($clientes as $cliente): ?>

                        <tr>
                            <td>
                                <strong><?= escapar($cliente['nome']) ?></strong>
                            </td>

                            <td><?= escapar($cliente['telefone']) ?></td>

                            <td><?= escapar($cliente['cidade']) ?></td>

                            <td>
                                <?= date(
                                    'd/m/Y H:i',
                                    strtotime($cliente['ultima_interacao'])
                                ) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

    </section>

    <!-- COTAÇÕES -->

    <section class="secao" id="cotacoes">

        <div class="secao-cabecalho">
            <div class="etiqueta">ATENDIMENTO</div>
            <h2>Solicitações de cotação</h2>
            <p>
                Acompanhe os pedidos enviados pelos clientes através do site.
            </p>
        </div>

        <div class="tabela-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Cliente / mensagem</th>
                        <th>Telefone</th>
                        <th>Cidade</th>
                        <th>Seguro</th>
                        <th>Data</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!$cotacoes): ?>

                    <tr>
                        <td colspan="6" class="vazio">
                            Nenhuma cotação recebida ainda.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($cotacoes as $c): ?>

                        <tr>

                            <td>
                                <strong><?= escapar($c['nome']) ?></strong>

                                <?php if (!empty($c['mensagem'])): ?>
                                    <small>
                                        <?= escapar($c['mensagem']) ?>
                                    </small>
                                <?php endif; ?>
                            </td>

                            <td><?= escapar($c['telefone']) ?></td>

                            <td><?= escapar($c['cidade']) ?></td>

                            <td><?= escapar($c['produto']) ?></td>

                            <td>
                                <?= date(
                                    'd/m/Y H:i',
                                    strtotime($c['criado_em'])
                                ) ?>
                            </td>

                            <td>

                                <form method="post">

                                    <input type="hidden"
                                           name="csrf"
                                           value="<?= escapar($_SESSION['admin_csrf']) ?>">

                                    <input type="hidden"
                                           name="acao"
                                           value="atualizar_cotacao">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int)$c['id'] ?>">

                                    <div class="status-form">

                                        <select name="status">

                                            <?php foreach (
                                                ['Pendente', 'Em atendimento', 'Concluída']
                                                as $status
                                            ): ?>

                                                <option
                                                    value="<?= escapar($status) ?>"
                                                    <?= $c['status'] === $status ? 'selected' : '' ?>
                                                >
                                                    <?= escapar($status) ?>
                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                        <button class="botao" type="submit">
                                            Salvar status
                                        </button>

                                    </div>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <!-- VENDAS E CONTRATOS -->

    <section class="secao" id="vendas">

        <div class="secao-cabecalho">
            <div class="etiqueta">COMERCIAL</div>
            <h2>Vendas e seguros contratados</h2>
            <p>
                Registre as contratações realizadas e acompanhe os pagamentos.
            </p>
        </div>

        <!-- FORMULÁRIO DE NOVA VENDA -->

        <form method="post" class="formulario-venda">

            <h2>Registrar nova contratação</h2>

            <input type="hidden"
                   name="csrf"
                   value="<?= escapar($_SESSION['admin_csrf']) ?>">

            <input type="hidden"
                   name="acao"
                   value="criar_venda">

            <div class="campos">

                <div class="campo">
                    <label>Nome do cliente *</label>
                    <input name="nome" maxlength="150" required>
                </div>

                <div class="campo">
                    <label>Telefone *</label>
                    <input name="telefone" maxlength="25" required>
                </div>

                <div class="campo">
                    <label>Cidade *</label>
                    <input name="cidade" maxlength="100" required>
                </div>

                <div class="campo">
                    <label>Tipo de seguro *</label>
                    <select name="produto" required>
                        <option value="">Selecione</option>
                        <option>Automóvel</option>
                        <option>Motocicleta</option>
                        <option>Vida</option>
                        <option>Residencial</option>
                        <option>Empresarial</option>
                        <option>Saúde</option>
                        <option>Rural / Agronegócio</option>
                        <option>Outros</option>
                    </select>
                </div>

                <div class="campo">
                    <label>Valor da contratação (R$) *</label>
                    <input type="number"
                           name="valor"
                           min="0"
                           step="0.01"
                           required>
                </div>

                <div class="campo">
                    <label>Número da apólice</label>
                    <input name="numero_apolice" maxlength="100">
                </div>

                <div class="campo">
                    <label>Situação do contrato</label>
                    <select name="status_contrato">
                        <option value="Ativo">Ativo</option>
                        <option value="Encerrado">Encerrado</option>
                        <option value="Cancelado">Cancelado</option>
                    </select>
                </div>

                <div class="campo">
                    <label>Situação do pagamento</label>
                    <select name="status_pagamento">
                        <option value="Pendente">Pendente</option>
                        <option value="Pago">Pago</option>
                        <option value="Atrasado">Atrasado</option>
                        <option value="Cancelado">Cancelado</option>
                    </select>
                </div>

                <div class="campo">
                    <label>Cotação relacionada (opcional)</label>
                    <select name="cotacao_id">
                        <option value="">Nenhuma</option>

                        <?php foreach ($cotacoes as $c): ?>
                            <option value="<?= (int)$c['id'] ?>">
                                #<?= (int)$c['id'] ?> -
                                <?= escapar($c['nome']) ?> -
                                <?= escapar($c['produto']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

            </div>

            <button class="botao" type="submit">
                + Registrar contratação
            </button>

        </form>

        <!-- LISTA DE VENDAS -->

        <div class="tabela-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Telefone</th>
                        <th>Seguro</th>
                        <th>Valor</th>
                        <th>Apólice</th>
                        <th>Contrato</th>
                        <th>Pagamento</th>
                        <th>Atualizar</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!$vendas): ?>

                    <tr>
                        <td colspan="8" class="vazio">
                            Nenhuma contratação registrada ainda.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($vendas as $v): ?>

                        <tr>

                            <td>
                                <strong><?= escapar($v['nome']) ?></strong>
                                <small><?= escapar($v['cidade']) ?></small>
                            </td>

                            <td><?= escapar($v['telefone']) ?></td>

                            <td><?= escapar($v['produto']) ?></td>

                            <td>
                                R$ <?= number_format(
                                    (float)$v['valor'],
                                    2,
                                    ',',
                                    '.'
                                ) ?>
                            </td>

                            <td>
                                <?= escapar($v['numero_apolice'] ?: 'Não informada') ?>
                            </td>

                            <td><?= escapar($v['status_contrato']) ?></td>

                            <td><?= escapar($v['status_pagamento']) ?></td>

                            <td>

                                <form method="post">

                                    <input type="hidden"
                                           name="csrf"
                                           value="<?= escapar($_SESSION['admin_csrf']) ?>">

                                    <input type="hidden"
                                           name="acao"
                                           value="atualizar_venda">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int)$v['id'] ?>">

                                    <label>Contrato</label>

                                    <select name="status_contrato">
                                        <?php foreach (
                                            ['Ativo', 'Encerrado', 'Cancelado']
                                            as $s
                                        ): ?>
                                            <option
                                                value="<?= escapar($s) ?>"
                                                <?= $v['status_contrato'] === $s ? 'selected' : '' ?>
                                            >
                                                <?= escapar($s) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <label>Pagamento</label>

                                    <select name="status_pagamento">
                                        <?php foreach (
                                            ['Pendente', 'Pago', 'Atrasado', 'Cancelado']
                                            as $s
                                        ): ?>
                                            <option
                                                value="<?= escapar($s) ?>"
                                                <?= $v['status_pagamento'] === $s ? 'selected' : '' ?>
                                            >
                                                <?= escapar($s) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <button class="botao" type="submit">
                                        Salvar
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

<footer class="rodape">
    GERMAX Administradora de Seguros · Painel administrativo
</footer>

</body>
</html>
