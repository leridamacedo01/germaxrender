
<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';

$setupKey = getenv('ADMIN_SETUP_KEY') ?: '';

if ($setupKey === '') {
    http_response_code(404);
    exit('Página de configuração desativada.');
}

$total = (int) db()->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();

$erro = '';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $chave = (string) ($_POST['chave'] ?? '');
    $nome = trim((string) ($_POST['nome'] ?? 'Administrador GERMAX'));
    $usuario = 'ADM123';
    $senha = (string) ($_POST['senha'] ?? '');

    if ($total > 0) {

        $erro = 'Já existe um administrador. A configuração inicial foi encerrada.';

    } elseif (!hash_equals($setupKey, $chave)) {

        $erro = 'Chave de configuração incorreta.';

    } elseif ($nome === '' || strlen($senha) < 12) {

        $erro = 'Preencha os campos. A senha precisa ter pelo menos 12 caracteres.';

    } else {

        $hash = password_hash($senha, PASSWORD_DEFAULT);

        $stmt = db()->prepare("
            INSERT INTO usuarios (nome, usuario, senha, tipo)
            VALUES (:nome, :usuario, :senha, 'admin')
        ");

        try {

            $stmt->execute([
                'nome' => $nome,
                'usuario' => $usuario,
                'senha' => $hash
            ]);

            $sucesso = true;

        } catch (PDOException $e) {

            $erro = 'Não foi possível criar o administrador. Verifique se o usuário já existe.';

        }
    }
}
?>

<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Configuração inicial GERMAX</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #111;
            color: #222;
            font: 15px Arial;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
        }

        .box {
            width: min(100%, 460px);
            background: #F6F2EA;
            border-radius: 12px;
            padding: 32px;
        }

        .logo {
            width: 230px;
            max-width: 100%;
            display: block;
            margin: 0 auto 22px;
        }

        h1 {
            font: 600 26px Georgia;
            text-align: center;
        }

        p {
            color: #666;
            line-height: 1.5;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 13px;
            margin: 15px 0 6px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[readonly] {
            background: #e8e4dc;
            cursor: not-allowed;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #B78A3C;
            color: white;
            border: 0;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
            cursor: pointer;
        }

        .msg {
            padding: 12px;
            background: #f8dddd;
            color: #8c1e1e;
            border-radius: 5px;
        }

        .ok {
            background: #e0f1e3;
            color: #1e6330;
        }
    </style>

</head>

<body>

<main class="box">

    <img class="logo" src="logo.webp" alt="GERMAX">

    <h1>Configuração do administrador</h1>

    <?php if ($sucesso): ?>

        <p class="msg ok">
            Administrador criado com sucesso!
            Agora remova a variável ADMIN_SETUP_KEY
            nas configurações do Render e faça um novo deploy.
            Depois acesse a página de login.
        </p>

    <?php elseif ($total > 0): ?>

        <p class="msg">
            Já existe um administrador cadastrado.
            Por segurança, esta página não permite criar outro.
        </p>

    <?php else: ?>

        <p>
            Crie o primeiro usuário administrador da GERMAX.
            Utilize uma senha forte com pelo menos 12 caracteres.
        </p>

        <?php if ($erro): ?>

            <p class="msg">
                <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
            </p>

        <?php endif; ?>

        <form method="post">

            <label>Chave de configuração (ADMIN_SETUP_KEY)</label>
            <input type="password" name="chave" required>

            <label>Nome</label>
            <input
                type="text"
                name="nome"
                value="Administrador GERMAX"
                required
            >

            <label>Usuário</label>
            <input
                type="text"
                name="usuario"
                value="ADM123""
                readonly
            >

            <label>Senha forte</label>
            <input
                type="password"
                name="senha"
                minlength="12"
                required
            >

            <button type="submit">
                Entrar como administrador
            </button>

        </form>

    <?php endif; ?>

</main>

</body>
</html>
