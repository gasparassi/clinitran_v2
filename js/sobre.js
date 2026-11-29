/* ==========================================================
   Clinitran Exames - sobre.js (página Sobre nós)
   1. Números animados ao aparecerem na tela
   2. Figura da clínica com efeito 3D
   ========================================================== */
(function () {
  'use strict';

  const { $, $$, movimentoReduzido } = window.Clinitran;

  /* ---------- 1. Números animados ---------- */
  function animarNumero(elemento) {
    const alvo = Number(elemento.dataset.alvo);
    if (movimentoReduzido) {
      elemento.textContent = alvo;
      return;
    }
    const duracao = 1400;
    const inicio = performance.now();

    function passo(agora) {
      const progresso = Math.min((agora - inicio) / duracao, 1);
      const suavizado = 1 - Math.pow(1 - progresso, 3); // desacelera no final
      elemento.textContent = Math.round(alvo * suavizado);
      if (progresso < 1) requestAnimationFrame(passo);
    }
    requestAnimationFrame(passo);
  }

  const observadorNumeros = new IntersectionObserver((entradas) => {
    entradas.forEach((entrada) => {
      if (entrada.isIntersecting) {
        animarNumero(entrada.target);
        observadorNumeros.unobserve(entrada.target);
      }
    });
  }, { threshold: 0.6 });

  $$('.numero').forEach((numero) => observadorNumeros.observe(numero));

  /* ---------- 2. Figura com efeito 3D ---------- */
  // A figura inclina levemente acompanhando o mouse
  const figura = $('#figuraClinica');
  if (!movimentoReduzido) {
    figura.addEventListener('pointermove', (evento) => {
      const area = figura.getBoundingClientRect();
      const x = (evento.clientX - area.left) / area.width - 0.5;
      const y = (evento.clientY - area.top) / area.height - 0.5;
      figura.style.setProperty('--ry', `${(x * 10).toFixed(2)}deg`);
      figura.style.setProperty('--rx', `${(-y * 10).toFixed(2)}deg`);
    });
    figura.addEventListener('pointerleave', () => {
      figura.style.setProperty('--rx', '0deg');
      figura.style.setProperty('--ry', '0deg');
    });
  }
})();
