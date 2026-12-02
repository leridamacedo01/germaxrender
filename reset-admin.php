
<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';

$chaveCorreta = getenv('ADMIN_RESET_KEY') ?: '';

if ($chaveCorreta === '') {
    http_response_code(404);
    exit('Página indisponível.');
}

if (empty($_SESSION['reset_csrf'])) {
    $_SESSION['reset_csrf'] = bin2hex(random_bytes(32));
}

$mensagem = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $chave = $_POST['chave'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $confirmacao = $_POST['confirmacao'] ?? '';
    $csrf = $_POST['csrf'] ?? '';

    if (!hash_equals($_SESSION['reset_csrf'], $csrf)) {
        $mensagem = 'Sessão inválida. Atualize a página.';
    } elseif (!hash_equals($chaveCorreta, $chave)) {
        $mensagem = 'Chave incorreta.';
    } elseif (strlen($senha) < 12) {
        $mensagem = 'A senha precisa ter pelo menos 12 caracteres.';
    } elseif ($senha !== $confirmacao) {
        $mensagem = 'As senhas não são iguais.';
    } else {

        $pdo = db();

        $admin = $pdo->query(
            "SELECT id, usuario FROM usuarios
             WHERE tipo = 'admin'
             ORDER BY id ASC LIMIT 1"
        )->fetch();

        if (!$admin) {
            $mensagem = 'Administrador não encontrado.';
        } else {

            $hash = password_hash($senha, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "UPDATE usuarios SET senha = :senha WHERE id = :id"
            );

            $stmt->execute([
                'senha' => $hash,
                'id' => $admin['id']
            ]);

            $usuario = $admin['usuario'];
            $mensagem = 'Senha alterada com sucesso!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Redefinir administrador GERMAX</title>
<style>
body {
    background:#111;
    font-family:Arial,sans-serif;
    display:grid;
    place-items:center;
    min-height:100vh;
    margin:0;
    padding:20px;
    box-sizing:border-box;
}
main {
    background:#F6F2EA;
    padding:35px;
    border-radius:12px;
    width:100%;
    max-width:400px;
    box-sizing:border-box;
}
h2 { color:#222; }
label { display:block; margin-top:15px; }
input {
    width:100%;
    padding:12px;
    margin-top:7px;
    box-sizing:border-box;
}
button {
    margin-top:20px;
    width:100%;
    padding:14px;
    background:#B78A3C;
    color:white;
    border:0;
    cursor:pointer;
    font-weight:bold;
}
p { overflow-wrap:anywhere; }
</style>
</head>
<body>
<main>
<h2>GERMAX - Nova senha</h2>

<?php if ($mensagem): ?>
<p><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<?php if (!$usuario): ?>
<form method="POST">

<input type="hidden" name="csrf"
value="<?= htmlspecialchars($_SESSION['reset_csrf'], ENT_QUOTES, 'UTF-8') ?>">

<label>Chave de redefinição</label>
<input type="password" name="chave" required>

<label>Nova senha</label>
<input type="password" name="senha" minlength="12" required>

<label>Confirme a nova senha</label>
<input type="password" name="confirmacao" minlength="12" required>

<button type="submit">Alterar senha</button>
</form>
<?php else: ?>
<p>Usuário administrador: <strong><?= htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8') ?></strong></p>
<p>Agora você pode entrar com sua nova senha.</p>
<?php endif; ?>

</main>
</body>
</html>
