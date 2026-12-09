
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111111">

    <title>Acesso | GERMAX Administradora de Seguros</title>

    <style>
        .admin {
    display: block;
    padding: 16px;
    margin-top: 15px;
    border-radius: 7px;
    background: #B78A3C;
    color: #fff;
    text-decoration: none;
    font-weight: 800;
    transition: .2s;
}

.admin:hover {
    background: #98702f;
    transform: translateY(-2px);
}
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
            width: min(100%, 550px);
            background: var(--marfim);
            padding: 48px 38px;
            border: 1px solid rgba(183, 138, 60, .5);
            border-radius: 16px;
            box-shadow: 0 24px 80px #0008;
            text-align: center;
        }

        .logo {
            display: block;
            width: min(100%, 280px);
            height: auto;
            margin: 0 auto 32px;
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
            font-size: 34px;
            font-weight: 600;
            margin: 12px 0;
        }

        .sub {
            color: #777;
            font-size: 15px;
            line-height: 1.6;
            margin: 0 0 32px;
        }

        .client {
            display: block;
            padding: 18px;
            border-radius: 7px;
            background: #171717;
            color: #fff;
            text-decoration: none;
            font-weight: 800;
            transition: .2s;
        }

        .client:hover {
            background: #302a20;
            transform: translateY(-2px);
        }

        .foot {
            margin-top: 32px;
            color: #999;
            font-size: 11px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 35px 22px;
            }

            h1 {
                font-size: 28px;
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

        <div class="eyebrow">Acesso ao sistema</div>

        <h1>Bem-vindo à GERMAX</h1>

        <p class="sub">
            Escolha como deseja acessar.
        </p>

        <a class="client" href="site.php">
            Entrar como cliente ↗
        </a>

        <a class="admin" href="admin-login.php">
           Painel do administrador ↗
        </a>
        <div class="foot">
            GERMAX Administradora de Seguros
        </div>

    </main>

</body>
</html>
