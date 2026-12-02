# GERMAX — site com login e painel administrativo (Render)

Este pacote mantém a página institucional enviada e acrescenta:
- Tela inicial de acesso com opção **Cliente** e **Administrador**.
- Acesso do cliente ao site institucional original.
- Login administrativo com senha armazenada usando `password_hash`.
- Painel com total de cotações, pendentes, em atendimento e concluídas.
- Visualização das cotações, atualização de status e exclusão.
- Registro das cotações no PostgreSQL antes de abrir o WhatsApp.
- Proteção por sessão, token CSRF e bloqueio temporário após tentativas repetidas de login.

## Arquivos principais

- `index.php`: envia o visitante para o login.
- `login.php`: tela de acesso.
- `site.php`: site institucional original, com a integração do formulário.
- `painel.php`: painel administrativo.
- `salvar_cotacao.php`: grava as solicitações.
- `setup-admin.php`: cria o primeiro administrador uma única vez.
- `includes/db.php`: conexão PostgreSQL e criação automática das tabelas.
- `Dockerfile`: ambiente PHP/Apache para Render.
- `render.yaml`: configuração do serviço no Render.
- `style.css`, `script.js`, `logo.webp`, `logo2.png`, `germax.jpg`: arquivos do site original.

## Publicar no Render + GitHub

1. Extraia o ZIP.
2. Envie **todos os arquivos e pastas** para a raiz de um repositório GitHub (não envie a pasta externa que contém o projeto; envie o conteúdo dela).
3. No Render, escolha **New > Blueprint** e conecte o repositório. O arquivo `render.yaml` cria um Web Service Docker.
   - Se preferir criar manualmente: **New > Web Service**, conecte o repositório e selecione **Docker** como runtime.
4. Crie um banco **PostgreSQL** no Render, de preferência na mesma região do Web Service.
5. Copie a **Internal Database URL** do PostgreSQL e cadastre no serviço como variável `DATABASE_URL`.
   - Se usar Blueprint, o Render solicitará a variável `DATABASE_URL` porque está marcada como `sync: false`.
6. O `render.yaml` gera `ADMIN_SETUP_KEY` automaticamente. No painel do serviço, copie o valor dessa variável.
7. Aguarde o deploy terminar e abra `https://SEU-SERVICO.onrender.com/setup-admin.php`.
8. Preencha a chave `ADMIN_SETUP_KEY`, o nome, o usuário e uma senha forte (mínimo 12 caracteres). A senha não vem pré-definida: você cria a sua.
9. Depois que o administrador for criado, **remova a variável `ADMIN_SETUP_KEY`** nas Environment Variables do serviço e faça um novo deploy/restart. A página de configuração ficará desativada.
10. Acesse `https://SEU-SERVICO.onrender.com/`. O login será a página inicial.

### Banco de dados e custos

O serviço web pode usar o plano gratuito do Render para testes, sujeito às limitações do plano (incluindo suspensão após inatividade). O PostgreSQL gratuito do Render expira após 30 dias; portanto, **não use banco gratuito para guardar cotações reais por longo prazo**. Para produção, escolha um plano PostgreSQL pago com persistência e configure backups conforme a necessidade da empresa. Consulte os preços e limites atuais do Render antes de contratar.

## Testar localmente com Docker (opcional)

Com Docker Desktop instalado, dentro da pasta do projeto execute:

```bash
docker compose up --build
```

Abra `http://localhost:10000/`. A chave local de configuração é `local-only-change-this-key`.
Crie o administrador em `http://localhost:10000/setup-admin.php` e, após criar, encerre o container e remova `ADMIN_SETUP_KEY` do `docker-compose.yml` antes de usar o ambiente local com dados reais.

## Segurança e privacidade

- Não compartilhe a `DATABASE_URL` nem `ADMIN_SETUP_KEY`.
- Não coloque senhas reais no GitHub.
- Use HTTPS (o Render fornece TLS para o domínio `onrender.com`).
- Configure uma política de privacidade adequada e revise o texto de consentimento antes de coletar dados reais.
- Faça backups do PostgreSQL e restrinja o acesso ao painel a pessoas autorizadas.
- O site público pode ser acessado por `site.php`; o login é a porta de entrada padrão, mas o conteúdo institucional não é privado.
- A área administrativa exige sessão autenticada.

## Observação

A aparência do site institucional foi mantida a partir dos arquivos enviados. Foram feitas apenas as alterações funcionais necessárias para carregar a página em PHP, apontar para o arquivo correto da logo e registrar a cotação antes de abrir o WhatsApp.
