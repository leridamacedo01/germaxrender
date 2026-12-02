// ==========================================
// GERMAX - JAVASCRIPT
// ==========================================


// 1. FOTOS AUTOMÁTICAS DA PRIMEIRA PÁGINA

const heroSlides = document.querySelectorAll(".hero-slide");

if (heroSlides.length > 1) {

  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)"
  ).matches;

  // Carrega as fotografias antecipadamente
  heroSlides.forEach((slide) => {

    const imageUrl = slide.style.backgroundImage.match(
      /url\(["']?(.*?)["']?\)/
    );

    if (imageUrl && imageUrl[1]) {

      const preload = new Image();
      preload.src = imageUrl[1];

    }

  });

  // Alternância automática a cada 4,5 segundos
  if (!prefersReducedMotion) {

    let activeSlide = 0;

    window.setInterval(() => {

      heroSlides[activeSlide].classList.remove("is-active");

      activeSlide = (activeSlide + 1) % heroSlides.length;

      heroSlides[activeSlide].classList.add("is-active");

    }, 4500);

  }

}


// 2. MENU PARA CELULARES

const menuToggle = document.getElementById("menuToggle");
const navMenu = document.getElementById("navMenu");

menuToggle.addEventListener("click", () => {

  const isOpen = navMenu.classList.toggle("open");

  menuToggle.setAttribute("aria-expanded", String(isOpen));

  menuToggle.setAttribute(
    "aria-label",
    isOpen ? "Fechar menu" : "Abrir menu"
  );

});


// Fecha o menu quando clicar em uma seção

navMenu.querySelectorAll("a").forEach((link) => {

  link.addEventListener("click", () => {

    navMenu.classList.remove("open");

    menuToggle.setAttribute("aria-expanded", "false");

    menuToggle.setAttribute("aria-label", "Abrir menu");

  });

});


// 3. SELEÇÃO AUTOMÁTICA DO TIPO DE SEGURO

document.querySelectorAll("[data-product]").forEach((link) => {

  link.addEventListener("click", () => {

    const productSelect = document.getElementById("product");

    productSelect.value = link.dataset.product;

  });

});


// 4. FORMATAÇÃO AUTOMÁTICA DO TELEFONE

const phoneInput = document.getElementById("phone");

phoneInput.addEventListener("input", () => {

  let digits = phoneInput.value
    .replace(/\D/g, "")
    .slice(0, 11);

  if (digits.length > 10) {

    digits = digits.replace(
      /^(\d{2})(\d{5})(\d{4}).*/,
      "($1) $2-$3"
    );

  } else if (digits.length > 6) {

    digits = digits.replace(
      /^(\d{2})(\d{4})(\d{0,4}).*/,
      "($1) $2-$3"
    );

  } else if (digits.length > 2) {

    digits = digits.replace(
      /^(\d{2})(\d*)/,
      "($1) $2"
    );

  } else if (digits.length > 0) {

    digits = digits.replace(
      /^(\d*)/,
      "($1"
    );

  }

  phoneInput.value = digits;

});


// 5. FORMULÁRIO DE COTAÇÃO: REGISTRA NO BANCO E ABRE O WHATSAPP

const quoteForm = document.getElementById("quoteForm");

const feedback = document.getElementById("formFeedback");

quoteForm.addEventListener("submit", async (event) => {

  event.preventDefault();

  // Verifica se todos os campos obrigatórios foram preenchidos

  if (!quoteForm.reportValidity()) {
    return;
  }

  // Captura as informações do formulário

  const formData = new FormData(quoteForm);

  const name = formData.get("name").trim();

  const phone = formData.get("phone").trim();

  const city = formData.get("city").trim();

  const product = formData.get("product");

  const message = formData.get("message").trim();


  // Abre uma janela durante o clique para evitar bloqueio do navegador.
  const whatsappWindow = window.open("about:blank", "_blank");

  feedback.textContent = "Registrando sua solicitação...";

  try {
    const response = await fetch("salvar_cotacao.php", {
      method: "POST",
      body: formData,
      headers: { "Accept": "application/json" }
    });

    const result = await response.json();

    if (!response.ok || !result.sucesso) {
      throw new Error(result.erro || "Não foi possível registrar sua solicitação.");
    }

  // Monta a mensagem que será enviada

  const text = [

    "Olá, GERMAX! Gostaria de solicitar uma cotação.",

    "",

    `Nome: ${name}`,

    `Meu WhatsApp: ${phone}`,

    `Cidade/UF: ${city}`,

    `Seguro de interesse: ${product}`,

    message ? `Mensagem: ${message}` : ""

  ].filter(Boolean).join("\n");


  // Número de WhatsApp da GERMAX

  const whatsappUrl =
    `https://wa.me/5566984261760?text=${encodeURIComponent(text)}`;


  feedback.textContent =
    "Abrindo o WhatsApp para você concluir o envio da mensagem...";


  // Abre o WhatsApp depois que o banco confirmar o registro.
  if (whatsappWindow) {
    whatsappWindow.location.href = whatsappUrl;
  } else {
    window.location.href = whatsappUrl;
  }

  feedback.textContent = "Solicitação registrada! Abrindo o WhatsApp...";
  quoteForm.reset();

  } catch (error) {
    if (whatsappWindow) whatsappWindow.close();
    feedback.textContent = error.message || "Erro ao registrar a solicitação. Tente novamente.";
  }

});


// 6. ANO AUTOMÁTICO NO RODAPÉ

document.getElementById("year").textContent =
  new Date().getFullYear();


/* =========================================
   GERMAX - ANIMAÇÃO DA ÁREA DE SOLUÇÕES
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    const cards = document.querySelectorAll(".solution-card");

    // Adiciona a classe de animação
    cards.forEach(function (card, index) {

        card.classList.add("reveal-card");

        // Pequeno atraso entre os cartões
        card.style.transitionDelay = (index * 100) + "ms";

    });

    // Verifica se o navegador suporta animações
    if ("IntersectionObserver" in window) {

        const observer = new IntersectionObserver(function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add("visible");

                    observer.unobserve(entry.target);

                }

            });

        }, {
            threshold: 0.12
        });

        cards.forEach(function (card) {
            observer.observe(card);
        });

    } else {

        // Alternativa para navegadores antigos
        cards.forEach(function (card) {
            card.classList.add("visible");
        });

    }

});
