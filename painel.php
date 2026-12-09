
<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

exigirAdmin();

$pdo = db();

// Proteção CSRF
if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}

// Processamento das ações administrativas
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = (string)($_POST['csrf'] ?? '');

    if (!hash_equals($_SESSION['admin_csrf'], $token)) {
        http_response_code(403);
        exit('Solicitação inválida. Atualize a página.');
    }

    $id = filter_var(
        $_POST['id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $acao = (string)($_POST['acao'] ?? '');

    // Atualizar status da cotação
    if ($id && $acao === 'status') {

        $status = (string)($_POST['status'] ?? '');

        $permitidos = [
            'Pendente',
            'Em atendimento',
            'Concluída'
        ];

        if (in_array($status, $permitidos, true)) {

            $stmt = $pdo->prepare(
                "UPDATE cotacoes
                 SET status = :status
                 WHERE id = :id"
            );

            $stmt->execute([
                'status' => $status,
                'id' => $id
            ]);
        }

    // Excluir cotação
    } elseif ($id && $acao === 'excluir') {

        $stmt = $pdo->prepare(
            "DELETE FROM cotacoes WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);
    }

    header('Location: painel.php');
    exit;
}

// Indicadores do painel
$total = (int)$pdo->query(
    "SELECT COUNT(*) FROM cotacoes"
)->fetchColumn();

$pendentes = (int)$pdo->query(
    "SELECT COUNT(*) FROM cotacoes
     WHERE status = 'Pendente'"
)->fetchColumn();

$andamento = (int)$pdo->query(
    "SELECT COUNT(*) FROM cotacoes
     WHERE status = 'Em atendimento'"
)->fetchColumn();

$concluidas = (int)$pdo->query(
    "SELECT COUNT(*) FROM cotacoes
     WHERE status = 'Concluída'"
)->fetchColumn();

// Buscar solicitações
$cotacoes = $pdo->query(
    "SELECT * FROM cotacoes
     ORDER BY criado_em DESC
     LIMIT 500"
)->fetchAll();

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
    --black: #111;
    --gold: #B78A3C;
    --cream: #F6F2EA;
    --ink: #26231e;
    --muted: #777;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f3f0e9;
    color: var(--ink);
    font-family: Manrope, Arial, sans-serif;
}

.top {
    background: var(--black);
    color: white;
    padding: 18px 4%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    border-bottom: 3px solid var(--gold);
}

.brand {
    display: flex;
    align-items: center;
    gap: 15px;
}

.brand img {
    width: 175px;
    height: auto;
}

.brand span {
    color: #d6b16c;
    font-size: 11px;
    letter-spacing: .15em;
    font-weight: 800;
}

.top-right {
    font-size: 13px;
    color: #ddd;
}

.top-right a {
    color: #e2bd76;
    text-decoration: none;
    margin-left: 15px;
}

main {
    width: min(1280px, 94%);
    margin: 34px auto;
}

.intro {
    display: flex;
    justify-content: space-between;
    align-items: end;
    gap: 20px;
    flex-wrap: wrap;
}

.eyebrow {
    color: #9a7436;
    font-size: 11px;
    letter-spacing: .16em;
    font-weight: 800;
}

h1 {
    font: 700 36px 'Cormorant Garamond', Georgia;
    margin: 5px 0;
}

.intro p {
    color: var(--muted);
    margin: 0 0 5px;
    font-size: 13px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin: 26px 0;
}

.card {
    background: white;
    border: 1px solid #e9e3d8;
    border-radius: 10px;
    padding: 21px;
    box-shadow: 0 5px 20px #1b160b08;
}

.card span {
    font-size: 12px;
    color: var(--muted);
}

.card strong {
    display: block;
    font-size: 31px;
    margin-top: 9px;
    color: #1a1814;
}

.card.gold {
    border-top: 3px solid var(--gold);
}

.panel {
    background: white;
    border: 1px solid #e9e3d8;
    border-radius: 10px;
    padding: 22px;
    box-shadow: 0 5px 20px #1b160b08;
}

.panel-head {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
}

.panel h2 {
    font: 700 25px 'Cormorant Garamond', Georgia;
    margin: 0 0 4px;
}

.panel-head p {
    color: var(--muted);
    font-size: 12px;
    margin: 0 0 16px;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px;
}

th {
    background: #171614;
    color: #e6c887;
    font-size: 10px;
    letter-spacing: .1em;
    text-transform: uppercase;
    text-align: left;
    padding: 13px 12px;
}

td {
    padding: 13px 12px;
    border-bottom: 1px solid #eee9e0;
    vertical-align: top;
    font-size: 12px;
}

td strong {
    font-size: 13px;
}

td small {
    display: block;
    color: var(--muted);
    margin-top: 5px;
    max-width: 250px;
    white-space: normal;
    overflow-wrap: anywhere;
}

select {
    padding: 8px;
    border: 1px solid #d9d1c4;
    border-radius: 5px;
    background: #fff;
    font: 12px Manrope;
}

.btn {
    border: 0;
    border-radius: 5px;
    padding: 9px 11px;
    font: 700 11px Manrope;
    cursor: pointer;
}

.save {
    background: var(--gold);
    color: white;
}

.delete {
    background: #f8e7e5;
    color: #9c2921;
}

.empty {
    text-align: center;
    color: #777;
    padding: 35px;
}

@media(max-width: 800px) {
    .cards {
        grid-template-columns: repeat(2, 1fr);
    }

    .brand img {
        width: 140px;
    }
}

@media(max-width: 460px) {
    .cards {
        grid-template-columns: 1fr;
    }

    .panel {
        padding: 14px;
    }

    h1 {
        font-size: 30px;
    }
}

</style>

</head>

<body>

<header class="top">

    <div class="brand">

        <img src="logo2.png" alt="GERMAX">

        <span>PAINEL ADMINISTRATIVO</span>

    </div>

    <div class="top-right">

        Olá,
        <?= h($_SESSION['admin_nome'] ?? 'Administrador') ?>

        <a href="sair.php">Sair ↗</a>

    </div>

</header>

<main>

    <div class="intro">

        <div>

            <div class="eyebrow">
                GESTÃO GERMAX
            </div>

            <h1>Painel administrativo</h1>

            <p>
                Acompanhe e gerencie as solicitações de cotação.
            </p>

        </div>

    </div>

    <section class="cards">

        <div class="card gold">
            <span>Total de solicitações</span>
            <strong><?= $total ?></strong>
        </div>

        <div class="card">
            <span>Pendentes</span>
            <strong><?= $pendentes ?></strong>
        </div>

        <div class="card">
            <span>Em atendimento</span>
            <strong><?= $andamento ?></strong>
        </div>

        <div class="card">
            <span>Concluídas</span>
            <strong><?= $concluidas ?></strong>
        </div>

    </section>

    <section class="panel">

        <div class="panel-head">

            <div>

                <h2>Solicitações recebidas</h2>

                <p>
                    Exibindo as 500 solicitações mais recentes.
                </p>

            </div>

        </div>

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>
                        <th>Cliente / mensagem</th>
                        <th>WhatsApp</th>
                        <th>Cidade</th>
                        <th>Seguro</th>
                        <th>Recebida em</th>
                        <th>Status</th>
                        <th>Excluir</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (!$cotacoes): ?>

                        <tr>
                            <td colspan="7" class="empty">
                                Ainda não há solicitações cadastradas.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($cotacoes as $c): ?>

                            <tr>

                                <td>

                                    <strong>
                                        <?= h($c['nome']) ?>
                                    </strong>

                                    <?php if (!empty($c['mensagem'])): ?>

                                        <small>
                                            <?= h($c['mensagem']) ?>
                                        </small>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?= h($c['telefone']) ?>
                                </td>

                                <td>
                                    <?= h($c['cidade']) ?>
                                </td>

                                <td>
                                    <?= h($c['produto']) ?>
                                </td>

                                <td>
                                    <?= h(date(
                                        'd/m/Y H:i',
                                        strtotime($c['criado_em'])
                                    )) ?>
                                </td>

                                <td>

                                    <form method="post">

                                        <input
                                            type="hidden"
                                            name="csrf"
                                            value="<?= h($_SESSION['admin_csrf']) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$c['id'] ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="acao"
                                            value="status"
                                        >

                                        <select
                                            name="status"
                                            aria-label="Status da cotação"
                                        >

                                            <?php foreach (
                                                ['Pendente', 'Em atendimento', 'Concluída']
                                                as $s
                                            ): ?>

                                                <option
                                                    value="<?= h($s) ?>"
                                                    <?= $c['status'] === $s ? 'selected' : '' ?>
                                                >
                                                    <?= h($s) ?>
                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                        <button class="btn save" type="submit">
                                            Salvar
                                        </button>

                                    </form>

                                </td>

                                <td>

                                    <form
                                        method="post"
                                        onsubmit="return confirm('Excluir esta solicitação permanentemente?')"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf"
                                            value="<?= h($_SESSION['admin_csrf']) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$c['id'] ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="acao"
                                            value="excluir"
                                        >

                                        <button class="btn delete" type="submit">
                                            Excluir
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

</body>
</html>
