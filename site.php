<?php
require_once __DIR__ . '/includes/session.php';
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="GERMAX Administradora de Seguros. Proteção para você, sua família, sua empresa e seu patrimônio.">
  <meta name="theme-color" content="#111111">

  <title>GERMAX Administradora de Seguros</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="style.css">
</head>

<body>

  <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

  <!-- CABEÇALHO -->
  <header class="header" id="topo">
    <div class="container nav-wrap">

      <a class="brand" href="#inicio" aria-label="GERMAX - início">
        <img
          src="logo.webp"
          alt="GERMAX Administradora de Seguros"
          class="brand-logo"
        >
      </a>

      <button
        class="menu-toggle"
        id="menuToggle"
        aria-label="Abrir menu"
        aria-expanded="false"
        aria-controls="navMenu"
      >
        <span></span>
        <span></span>
        <span></span>
      </button>

      <nav class="nav" id="navMenu" aria-label="Navegação principal">
        <a href="#seguros">Seguros</a>
        <a href="#sobre">Sobre</a>
        <a href="#como-funciona">Como funciona</a>
        <a href="#contato">Contato</a>

        <a class="button button-small" href="#cotacao">
          Fazer cotação <span>↗</span>
        </a>
      </nav>

    </div>
  </header>


  <main id="conteudo">

    <!-- PRIMEIRA PÁGINA / SLIDESHOW -->
    <section class="hero" id="inicio">

      <div class="hero-slideshow" aria-hidden="true">

        <div
          class="hero-slide is-active"
          style="background-image: url('https://images.unsplash.com/photo-1511895426328-dc8714191300?auto=format&fit=crop&w=2000&q=90')">
        </div>

        <div
          class="hero-slide"
          style="background-image: url('https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=2000&q=90')">
        </div>

        <div
          class="hero-slide"
          style="background-image: url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=2000&q=90')">
        </div>

      </div>

      <div class="hero-shade"></div>

      <div class="container hero-content">

        <p class="eyebrow">
          <span></span>
          PROTEÇÃO COM ORIENTAÇÃO DE VERDADE
        </p>

        <h1>
          Proteger bem é cuidar<br>
          <em>de quem importa.</em>
        </h1>

        <p class="hero-copy">
          Da sua família à sua empresa, da sua casa ao campo:
          conte com orientação para proteger o que você construiu
          e viver com mais tranquilidade.
        </p>

        <div class="hero-actions">

          <a class="button" href="#cotacao">
            Fazer uma cotação <span>↗</span>
          </a>

          <a
            class="button button-outline"
            href="https://wa.me/5566984261760?text=Ol%C3%A1%2C%20gostaria%20de%20uma%20cota%C3%A7%C3%A3o%20de%20seguro."
            target="_blank"
            rel="noopener noreferrer"
          >
            Falar no WhatsApp
          </a>

        </div>

        <div class="hero-note">
          <span class="note-line"></span>
          Atendimento próximo em Confresa e região
        </div>

      </div>

      <div class="hero-index">
        GERMAX <span>·</span> CONFIANÇA EM CADA ESCOLHA
      </div>

    </section>


    <!-- DIFERENCIAIS -->
    
<section class="germax-diferenciais" id="diferenciais">

    <div class="diferenciais-container">

        <div class="diferenciais-header">
            <span class="diferenciais-tag">POR QUE A GERMAX</span>

            <h2>
                Segurança começa com
                <span>uma boa conversa.</span>
            </h2>

            <p>
                Mais do que apresentar seguros, queremos entender
                sua história e encontrar a proteção ideal para você.
            </p>
        </div>

        <div class="diferenciais-grid">

            <article class="diferencial-card">
                <div class="diferencial-top">
                    <span class="diferencial-numero">01</span>
                    <span class="diferencial-icone">♡</span>
                </div>

                <div class="diferencial-linha"></div>

                <h3>Atendimento próximo</h3>

                <p>
                    Escutamos você para compreender o que realmente
                    precisa proteger. Aqui, cada pessoa importa.
                </p>

                <span class="diferencial-rodape">
                    CUIDADO EM CADA CONVERSA
                </span>
            </article>


            <article class="diferencial-card">
                <div class="diferencial-top">
                    <span class="diferencial-numero">02</span>
                    <span class="diferencial-icone">✧</span>
                </div>

                <div class="diferencial-linha"></div>

                <h3>Orientação objetiva</h3>

                <p>
                    Explicamos as opções com clareza, para que
                    você escolha com confiança e tranquilidade.
                </p>

                <span class="diferencial-rodape">
                    CLAREZA PARA DECIDIR
                </span>
            </article>


            <article class="diferencial-card diferencial-destaque">
                <div class="diferencial-top">
                    <span class="diferencial-numero">03</span>
                    <span class="diferencial-icone">✳</span>
                </div>

                <div class="diferencial-linha"></div>

                <h3>Soluções para diferentes necessidades</h3>

                <p>
                    Atendimento para pessoas, famílias,
                    empresas e agronegócio.
                </p>

                <span class="diferencial-rodape">
                    PROTEÇÃO PARA CADA REALIDADE
                </span>
            </article>

        </div>

        <div class="diferenciais-assinatura">
            <span class="assinatura-simbolo">G</span>
            <p>
                GERMAX — Proteger o que importa é o nosso compromisso.
            </p>
        </div>

    </div>

</section>

    <!-- SEGUROS -->
    

<!-- =====================================
     GERMAX - SEÇÃO DE SOLUÇÕES
===================================== -->

<section class="germax-solutions" id="seguros">

    <div class="solutions-container">

        <div class="solutions-heading">

            <div class="heading-left">
                <span class="section-tag">
                    SOLUÇÕES GERMAX
                </span>

                <h2>
                    Proteção para cada
                    <span>parte da sua vida.</span>
                </h2>
            </div>

            <div class="heading-right">
                <p>
                    Cada pessoa, família e negócio tem suas
                    próprias necessidades. Conte com a GERMAX
                    para proteger o que realmente importa.
                </p>

                <span class="heading-decoration">
                    PROTEGER É CUIDAR.
                </span>
            </div>

        </div>


        <div class="solutions-grid">

            <!-- AUTOMÓVEL -->
            <a href="#contato"
               class="solution-card"
               data-product="Automóvel">

                <img
                    src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1000&q=85"
                    alt="Automóvel moderno"
                    class="solution-image"
                >

                <div class="card-content">

                    <span class="card-number">01 / AUTOMÓVEL</span>

                    <h3>Seu caminho merece proteção.</h3>

                    <p>
                        Mais tranquilidade para você e seu veículo
                        em cada trajeto.
                    </p>

                    <span class="card-link">
                        Conhecer opções <span>↗</span>
                    </span>

                </div>
            </a>


            <!-- MOTOCICLETA -->
            <a href="#contato"
               class="solution-card"
               data-product="Motocicleta">

                <img
                    src="https://images.unsplash.com/photo-1558981806-ec527fa84c39?w=1000&q=85"
                    alt="Motocicleta na estrada"
                    class="solution-image"
                >

                <div class="card-content">

                    <span class="card-number">02 / MOTOCICLETA</span>

                    <h3>Liberdade para seguir em frente.</h3>

                    <p>
                        Proteção para acompanhar você
                        em todos os caminhos.
                    </p>

                    <span class="card-link">
                        Conhecer opções <span>↗</span>
                    </span>

                </div>
            </a>


            <!-- VIDA -->
            <a href="#contato"
               class="solution-card solution-featured"
               data-product="Seguro de vida">

                <img
                    src="https://images.unsplash.com/photo-1511895426328-dc8714191300?w=1200&q=85"
                    alt="Família reunida em momento especial"
                    class="solution-image"
                >

                <div class="card-content">

                    <span class="card-number">03 / VIDA</span>

                    <h3>Quem você ama merece cuidado.</h3>

                    <p>
                        Proteja sua família e ajude a construir
                        um futuro com mais tranquilidade.
                    </p>

                    <span class="card-link">
                        Conhecer opções <span>↗</span>
                    </span>

                </div>
            </a>


            <!-- RESIDENCIAL -->
            <a href="#contato"
               class="solution-card"
               data-product="Residencial">

                <img
                    src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1000&q=85"
                    alt="Casa moderna e aconchegante"
                    class="solution-image"
                >

                <div class="card-content">

                    <span class="card-number">04 / RESIDENCIAL</span>

                    <h3>Seu lar, seu bem mais precioso.</h3>

                    <p>
                        Proteção para sua casa e tudo
                        que faz dela um lugar especial.
                    </p>

                    <span class="card-link">
                        Conhecer opções <span>↗</span>
                    </span>

                </div>
            </a>


            <!-- EMPRESARIAL -->
            <a href="#contato"
               class="solution-card"
               data-product="Empresarial">

                <img
                    src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=1000&q=85"
                    alt="Equipe profissional trabalhando em conjunto"
                    class="solution-image"
                >

                <div class="card-content">

                    <span class="card-number">05 / EMPRESARIAL</span>

                    <h3>Seu negócio merece crescer protegido.</h3>

                    <p>
                        Soluções para cuidar do seu patrimônio,
                        equipe e operação.
                    </p>

                    <span class="card-link">
                        Conhecer opções <span>↗</span>
                    </span>

                </div>
            </a>


            <!-- SAÚDE -->
            <a href="#contato"
               class="solution-card"
               data-product="Saúde">

                <img
                    src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=1000&q=85"
                    alt="Profissional da área da saúde"
                    class="solution-image"
                >

                <div class="card-content">

                    <span class="card-number">06 / SAÚDE</span>

                    <h3>Cuidar de você é prioridade.</h3>

                    <p>
                        Alternativas para cuidar de pessoas,
                        famílias e equipes.
                    </p>

                    <span class="card-link">
                        Conhecer opções <span>↗</span>
                    </span>

                </div>
            </a>


            <!-- RURAL -->
            <a href="#contato"
               class="solution-card solution-rural"
               data-product="Rural e Agronegócio">

                <img
                    src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=1200&q=85"
                    alt="Plantação e paisagem rural"
                    class="solution-image"
                >

                <div class="card-content">

                    <span class="card-number">07 / RURAL E AGRONEGÓCIO</span>

                    <h3>Quem cuida da terra merece proteção.</h3>

                    <p>
                        Proteção alinhada à dinâmica do campo,
                        da produção e do patrimônio rural.
                    </p>

                    <span class="card-link">
                        Conhecer opções <span>↗</span>
                    </span>

                </div>
            </a>


            <!-- OUTROS -->
            <a href="#contato"
               class="solution-card"
               data-product="Outros seguros">

                <img
                    src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1000&q=85"
                    alt="Ambiente profissional moderno"
                    class="solution-image"
                >

                <div class="card-content">

                    <span class="card-number">08 / OUTROS SEGUROS</span>

                    <h3>Cada necessidade importa.</h3>

                    <p>
                        Converse com nossa equipe e encontre
                        soluções para o que você precisa.
                    </p>

                    <span class="card-link">
                        Conhecer opções <span>↗</span>
                    </span>

                </div>
            </a>

        </div>


        <!-- CHAMADA FINAL -->

        <div class="solutions-bottom">

            <div>
                <span>PRECISA DE AJUDA?</span>

                <h3>
                    Não sabe qual proteção escolher?
                </h3>
            </div>

            <a href="#contato">
                Nossa equipe pode ajudar você
                <span>↗</span>
            </a>

        </div>

    </div>

</section>


    <!-- SOBRE A GERMAX -->
    <section class="about section" id="sobre">

      <div class="container about-grid">

        <div class="about-visual">

          <img
            src="https://images.unsplash.com/photo-1511895426328-dc8714191300?auto=format&fit=crop&w=1100&q=85"
            alt="Família reunida ao ar livre"
            loading="lazy"
          >

          <div class="about-stamp">
            <span>GERMAX</span>
            <small>PERTO DE VOCÊ</small>
          </div>

        </div>


        <div class="about-copy">

          <p class="eyebrow">SOBRE A GERMAX</p>

          <h2>
            Mais proximidade.<br>
            <em>Mais clareza.</em>
          </h2>

          <p>
            A GERMAX Administradora de Seguros atua há mais de 20 anos
            com atendimento próximo e orientação clara para ajudar
            clientes a proteger o que importa.
          </p>

          <p>
            Nosso compromisso é tornar a contratação de seguros
            mais simples, transparente e compatível com cada necessidade.
          </p>

          <div class="about-signature">
            <span class="signature-line"></span>

            <span>
              Proteção bem orientada para você seguir em frente
              com tranquilidade.
            </span>
          </div>

          <a class="text-link" href="#contato">
            Conheça nossos canais de atendimento <span>↗</span>
          </a>

        </div>

      </div>

    </section>


    <!-- FAMÍLIA E DIVERSIDADE -->
    <section class="people-section section">

      <div class="container">

        <div class="section-heading">

          <div>
            <p class="eyebrow eyebrow-dark">O QUE REALMENTE IMPORTA</p>

            <h2>
              É sobre cuidar<br>
              <em>de pessoas.</em>
            </h2>
          </div>

          <p class="section-intro">
            Cada história é única. Por isso, acreditamos que proteger
            bem começa entendendo quem você ama, o que conquistou
            e os planos que deseja realizar.
          </p>

        </div>


        <div class="people-grid">

          <article class="people-card people-card-large">

            <img
              src="https://images.unsplash.com/photo-1511895426328-dc8714191300?auto=format&fit=crop&w=1200&q=85"
              alt="Família reunida em um momento especial"
              loading="lazy"
            >

            <div class="people-caption">
              <span>FAMÍLIA</span>
              <h3>
                Preservar os momentos que fazem a vida valer a pena.
              </h3>
            </div>

          </article>


          <article class="people-card">

            <img
              src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=900&q=85"
              alt="Grupo diverso de amigos reunidos e sorrindo"
              loading="lazy"
            >

            <div class="people-caption">
              <span>BEM-ESTAR</span>
              <h3>Viver com mais tranquilidade.</h3>
            </div>

          </article>


          <article class="people-card">

            <img
              src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=900&q=85"
              alt="Equipe de profissionais trabalhando em conjunto"
              loading="lazy"
            >

            <div class="people-caption">
              <span>NEGÓCIOS</span>
              <h3>Cuidar do que você constrói.</h3>
            </div>

          </article>

        </div>

      </div>

    </section>


    <!-- DIFERENCIAIS -->
    <section class="why section">

      <div class="container">

        <div class="center-heading">

          <p class="eyebrow eyebrow-dark">POR QUE A GERMAX</p>

          <h2>
            Segurança começa com<br>
            <em>uma boa conversa.</em>
          </h2>

        </div>


        <div class="why-grid">

          <article>
            <span class="why-icon">01</span>
            <h3>Atendimento próximo</h3>
            <p>
              Escutamos você para compreender o que realmente
              precisa proteger.
            </p>
          </article>

          <article>
            <span class="why-icon">02</span>
            <h3>Orientação objetiva</h3>
            <p>
              Explicamos as opções com clareza,
              sem complicar sua decisão.
            </p>
          </article>

          <article>
            <span class="why-icon">03</span>
            <h3>Soluções para diferentes necessidades</h3>
            <p>
              Atendimento para pessoas, famílias,
              empresas e agronegócio.
            </p>
          </article>

        </div>

      </div>

    </section>


    <!-- COMO FUNCIONA -->
    <section class="process section" id="como-funciona">

      <div class="container process-grid">

        <div>

          <p class="eyebrow">SIMPLES ASSIM</p>

          <h2>
            Do primeiro contato<br>
            à sua <em>escolha.</em>
          </h2>

          <p class="process-intro">
            Estamos aqui para ajudar você a entender as possibilidades
            e dar o próximo passo com mais confiança.
          </p>

          <a class="button" href="#cotacao">
            Começar uma cotação <span>↗</span>
          </a>

        </div>


        <ol class="steps">

          <li>
            <span>01</span>
            <div>
              <h3>Conte o que precisa</h3>
              <p>
                Fale sobre o que deseja proteger e tire suas dúvidas.
              </p>
            </div>
          </li>

          <li>
            <span>02</span>
            <div>
              <h3>Receba orientação e opções</h3>
              <p>
                Conheça alternativas que podem fazer sentido
                para sua necessidade.
              </p>
            </div>
          </li>

          <li>
            <span>03</span>
            <div>
              <h3>Escolha sua proteção</h3>
              <p>
                Avalie as condições e decida com as informações necessárias.
              </p>
            </div>
          </li>

        </ol>

      </div>

    </section>


    <!-- COTAÇÃO -->
    <section class="quote section" id="cotacao">

      <div class="container quote-grid">

        <div class="quote-copy">

          <p class="eyebrow">VAMOS CONVERSAR?</p>

          <h2>
            O que você quer<br>
            <em>proteger hoje?</em>
          </h2>

          <p>
            Preencha os dados básicos. Vamos preparar uma mensagem
            para você continuar o atendimento pelo WhatsApp.
          </p>

          <div class="quote-contact">
            <span>ATENDIMENTO DIRETO</span>
            <a href="https://wa.me/5566984261760" target="_blank" rel="noopener noreferrer">
              (66) 98426-1760 ↗
            </a>
          </div>

        </div>


        <form class="quote-form" id="quoteForm">
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

          <div class="form-heading">
            <span>01 — SOLICITAÇÃO</span>
            <h3>Solicite sua cotação</h3>
          </div>


          <label for="name">Seu nome</label>

          <input
            id="name"
            name="name"
            type="text"
            placeholder="Como podemos chamar você?"
            autocomplete="name"
            required
          >


          <div class="form-row">

            <div>
              <label for="phone">WhatsApp</label>

              <input
                id="phone"
                name="phone"
                type="tel"
                placeholder="(00) 00000-0000"
                autocomplete="tel"
                required
              >
            </div>

            <div>
              <label for="city">Cidade / UF</label>

              <input
                id="city"
                name="city"
                type="text"
                placeholder="Ex.: Confresa / MT"
                required
              >
            </div>

          </div>


          <label for="product">Qual seguro procura?</label>

          <select id="product" name="product" required>

            <option value="">Selecione uma opção</option>
            <option>Automóvel</option>
            <option>Motocicleta</option>
            <option>Vida</option>
            <option>Residencial</option>
            <option>Empresarial</option>
            <option>Saúde</option>
            <option>Rural / Agronegócio</option>
            <option>Outros</option>

          </select>


          <label for="message">
            Conte um pouco mais <span>(opcional)</span>
          </label>

          <textarea
            id="message"
            name="message"
            rows="3"
            placeholder="Se quiser, deixe uma mensagem."
          ></textarea>


          <label class="consent">

            <input type="checkbox" id="consent" required>

            <span>
              Autorizo a GERMAX a entrar em contato para atender
              minha solicitação. Consulte o aviso de privacidade.
            </span>

          </label>


          <button class="button form-button" type="submit">
            Enviar pelo WhatsApp <span>↗</span>
          </button>

          <p class="form-note">
            Sua solicitação será registrada para atendimento pela GERMAX
            e você poderá continuar a conversa pelo WhatsApp.
          </p>

          <p class="form-feedback" id="formFeedback" role="status" aria-live="polite"></p>

        </form>

      </div>

    </section>


    <!-- CONTATO -->
    
<section class="germax-contato" id="contato">

    <div class="contato-container">

        <div class="contato-intro">
            <span class="contato-tag">FALE COM A GERMAX</span>

            <h2>
                Estamos por <br>
                <em>perto de você.</em>
            </h2>

            <p>
                Proteger o que importa começa com uma boa conversa.
                Escolha seu canal preferido ou venha nos visitar.
                Nossa equipe está pronta para atender você!
            </p>

            <div class="contato-destaque">
                <span class="destaque-icon">✦</span>
                <div>
                    <strong>Atendimento próximo e humano.</strong>
                    <small>Conte com a GERMAX para proteger seu bem.</small>
                </div>
            </div>
        </div>


        <div class="contato-cards">

            <!-- WHATSAPP -->
            <a href="https://wa.me/5566984261760"
               target="_blank"
               class="contato-card whatsapp-card">

                <div class="contato-card-topo">
                    <div class="contato-icon whatsapp-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M20.5 3.5A11.8 11.8 0 0 0 12.1 0C5.5 0 .1 5.4.1 12c0 2.1.6 4.2 1.6 6L0 24l6.2-1.6a12 12 0 0 0 5.9 1.5h.1c6.6 0 12-5.4 12-12a12 12 0 0 0-3.7-8.4ZM12.1 22a10 10 0 0 1-5.1-1.4l-.4-.2-3.7 1 1-3.6-.3-.4A9.9 9.9 0 1 1 12.1 22Zm5.5-7.4c-.3-.2-1.7-.9-2-1s-.5-.2-.7.2c-.2.3-.8 1-1 1.2-.2.2-.3.2-.6.1-.3-.2-1.2-.5-2.3-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.4.1-.6l.5-.6c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5-.1-.2-.7-1.7-1-2.3-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1.1 1.1-1.1 2.6s1.1 3 1.2 3.2c.2.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.7-.7 1.9-1.4.2-.7.2-1.3.2-1.4-.1-.2-.3-.3-.6-.5Z"/>
                        </svg>
                    </div>

                    <span class="contato-seta">↗</span>
                </div>

                <span class="contato-label">WHATSAPP</span>

                <h3>Vamos conversar?</h3>

                <p>(66) 98426-1760</p>

                <span class="contato-link-texto">
                    Iniciar conversa →
                </span>
            </a>


            <!-- INSTAGRAM -->
            <a href="https://www.instagram.com/germaxcorretora/"
               target="_blank"
               class="contato-card instagram-card">

                <div class="contato-card-topo">
                    <div class="contato-icon instagram-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="18" cy="6" r="1" fill="currentColor"/>
                        </svg>
                    </div>

                    <span class="contato-seta">↗</span>
                </div>

                <span class="contato-label">INSTAGRAM</span>

                <h3>Acompanhe a GERMAX.</h3>

                <p>@germaxcorretora</p>

                <span class="contato-link-texto">
                    Visitar perfil →
                </span>
            </a>

            <!-- LOCALIZAÇÃO -->
            <div class="contato-localizacao">

                <div class="localizacao-imagem">
                    <img src="germax.jpg"
                         alt="Fachada da GERMAX Administradora de Seguros">

                    <span class="localizacao-selo">
                        NOSSA UNIDADE
                    </span>
                </div>

                <div class="localizacao-info">

                    <div class="localizacao-icon">⌖</div>

                    <span class="contato-label">ONDE ESTAMOS</span>

                    <h3>Será um prazer receber você.</h3>

                    <p>
                        Avenida Canaã, Centro,<br>
                        Confresa - MT,<br>
                        Prédio do Santander, 1º piso.
                    </p>

                    <a href="https://www.google.com/maps/search/?api=1&query=Avenida+Cana%C3%A3+Centro+Confresa+MT"
                       target="_blank"
                       class="localizacao-botao">
                        Ver localização no mapa ↗
                    </a>
         
                    <!-- E-MAIL -->
            <a href="mailto:germaxcorretora@outlook.com"
               class="contato-card email-card">

                <div class="contato-card-topo">
                    <div class="contato-icon email-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>
                    </div>

                    <span class="contato-seta">↗</span>
                </div>

                <span class="contato-label">E-MAIL</span>

                <h3>Envie sua mensagem.</h3>

                <p>germaxcorretora@outlook.com</p>

                <span class="contato-link-texto">
                    Enviar e-mail →
                </span>
            </a>

                </div>

            </div>

        </div>

    </div>

</section>
  </main>

  <!-- RODAPÉ -->
  <footer class="footer">

    <div class="container footer-main">

      <a class="brand brand-footer" href="#inicio" aria-label="GERMAX - início">

        <img
          src="logo2.png"
          alt="GERMAX Administradora de Seguros"
          class="footer-logo"
        >

      </a>

      <p>
        Proteção bem orientada para você seguir em frente
        com tranquilidade.
      </p>

      <a class="back-top" href="#topo">
        Voltar ao topo ↑
      </a>

    </div>


    <div class="container footer-bottom">

      <span>
        © <span id="year"></span> GERMAX. Todos os direitos reservados.
      </span>

      <span>
        As condições e coberturas dependem do produto,
        análise e contrato.
      </span>

    </div>


    <div class="container legal-note">
      Informações institucionais sujeitas à validação antes da publicação.
      Número de registro SUSEP e texto legal definitivo pendentes de confirmação.
    </div>

  </footer>


  <!-- BOTÃO FLUTUANTE DO WHATSAPP -->
  <a
    class="whatsapp-float"
    href="https://wa.me/5566984261760?text=Ol%C3%A1%2C%20gostaria%20de%20uma%20cota%C3%A7%C3%A3o%20de%20seguro."
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Fale com a GERMAX pelo WhatsApp">

    <span>◉</span>
    <span>Fale conosco</span>
  </a>


  <script src="script.js"></script>

</body>
</html>
