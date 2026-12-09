
<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: painel.php');
    exit;
}

if (empty($_SESSION['login_csrf'])) {
    $_SESSION['login_csrf'] = bin2hex(random_bytes(32));
}

$erro = '';
$bloqueadoAte = (int)($_SESSION['login_bloqueado_ate'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf'] ?? '';

    if (!hash_equals($_SESSION['login_csrf'], $token)) {

        $erro = 'Sessão expirada. Atualize a página e tente novamente.';

    } elseif (time() < $bloqueadoAte) {

        $erro = 'Muitas tentativas. Aguarde alguns minutos e tente novamente.';

    } else {

        $usuario = trim((string)($_POST['usuario'] ?? ''));
        $senha = (string)($_POST['senha'] ?? '');

        $stmt = db()->prepare("
            SELECT id, nome, usuario, senha, tipo
            FROM usuarios
            WHERE usuario = :usuario
            LIMIT 1
        ");

        $stmt->execute(['usuario' => $usuario]);

        $admin = $stmt->fetch();

        if (
            $admin &&
            $admin['tipo'] === 'admin' &&
            password_verify($senha, $admin['senha'])
        ) {

            session_regenerate_id(true);

            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_nome'] = $admin['nome'];
            $_SESSION['login_tentativas'] = 0;

            unset($_SESSION['login_bloqueado_ate']);

            header('Location: painel.php');
            exit;

        }

        $tentativas = (int)($_SESSION['login_tentativas'] ?? 0) + 1;

        $_SESSION['login_tentativas'] = $tentativas;

        if ($tentativas >= 5) {

            $_SESSION['login_bloqueado_ate'] = time() + 300;
            $_SESSION['login_tentativas'] = 0;

        }

        $erro = 'Usuário ou senha incorretos.';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111111">

    <title>Painel Administrativo | GERMAX</title>

    <style>
        :root {
            --preto: #111;
            --dourado: #B78A3C;
            --marfim: #F6F2EA;
            --texto: #29251d;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: radial-gradient(
                circle at 20% 15%,
                #29251f 0,
                #111 48%,
                #090909 100%
            );
            font-family: Manrope, Arial, sans-serif;
            color: var(--texto);
        }

        .login-card {
            width: min(100%, 440px);
            background: var(--marfim);
            padding: 42px 38px;
            border: 1px solid rgba(183, 138, 60, .5);
            border-radius: 16px;
            box-shadow: 0 24px 80px #0008;
            text-align: center;
        }

        .logo {
            display: block;
            width: min(100%, 280px);
            height: auto;
            margin: 0 auto 28px;
        }

        .eyebrow {
            color: #947033;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .18em;
            text-transform: uppercase;
        }

        h1 {
            font-family: Georgia, serif;
            font-size: 30px;
            font-weight: 600;
            margin: 10px 0;
        }

        .sub {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
            margin: 0 0 25px;
        }

        label {
            display: block;
            text-align: left;
            font-size: 12px;
            font-weight: 800;
            margin: 14px 0 7px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d9d2c6;
            border-radius: 6px;
            background: #fff;
            font: inherit;
            outline-color: var(--dourado);
        }

        .submit {
            width: 100%;
            margin-top: 20px;
            border: 0;
            border-radius: 6px;
            padding: 15px;
            background: var(--dourado);
            color: #fff;
            font: 800 13px Manrope, Arial;
            cursor: pointer;
        }

        .submit:hover {
            filter: brightness(.94);
        }

        .error {
            padding: 11px;
            border-radius: 6px;
            background: #fce9e7;
            color: #9b241b;
            font-size: 12px;
        }

        .back {
            display: inline-block;
            margin-top: 22px;
            color: #947033;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .back:hover {
            text-decoration: underline;
        }

        .foot {
            margin-top: 24px;
            color: #999;
            font-size: 11px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 32px 22px;
            }
        }
    </style>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

    <main class="login-card">

        <img
            class="logo"
            src="logo.webp"
            alt="GERMAX Administradora de Seguros"
        >

        <div class="eyebrow">Área restrita</div>

        <h1>Painel do Administrador</h1>

        <p class="sub">
            Entre com suas credenciais administrativas.
        </p>

        <?php if ($erro): ?>

            <p class="error">
                <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
            </p>

        <?php endif; ?>

        <form method="post" autocomplete="on">

            <input
                type="hidden"
                name="csrf"
                value="<?= htmlspecialchars($_SESSION['login_csrf'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="usuario">Usuário</label>

            <input
                id="usuario"
                name="usuario"
                type="text"
                autocomplete="username"
                maxlength="50"
                required
            >

            <label for="senha">Senha</label>

            <input
                id="senha"
                name="senha"
                type="password"
                autocomplete="current-password"
                required
            >

            <button class="submit" type="submit">
                Entrar no painel administrativo
            </button>

        </form>

        <a class="back" href="login.php">
            ← Voltar à página inicial
        </a>

        <div class="foot">
            GERMAX Administradora de Seguros
        </div>

    </main>

</body>
</html>
