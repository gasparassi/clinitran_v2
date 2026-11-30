/* ==========================================================
   Clinitran Exames - inicio.js (página inicial)
   1. Vídeo de fundo: pausar/reproduzir e economia de bateria
   2. Destaques: cards dos principais serviços
   ========================================================== */
(function () {
  'use strict';

  const { $, criarCardServico, ativarHolofote, observarRevelar, movimentoReduzido } = window.Clinitran;

  /* ---------- 1. Vídeo de fundo ---------- */
  const video = $('#heroVideo');
  const btnVideo = $('#btnVideo');
  let pausadoPeloUsuario = false;

  function atualizarBotaoVideo() {
    const pausado = video.paused;
    btnVideo.setAttribute('aria-pressed', String(pausado));
    $('i', btnVideo).className = pausado ? 'bi bi-play-fill' : 'bi bi-pause-fill';
    $('.btn-video-texto', btnVideo).textContent = pausado ? 'Reproduzir animação' : 'Pausar animação';
  }

  btnVideo.addEventListener('click', () => {
    if (video.paused) {
      pausadoPeloUsuario = false;
      video.play().catch(() => {});
    } else {
      pausadoPeloUsuario = true;
      video.pause();
    }
  });

  video.addEventListener('play', atualizarBotaoVideo);
  video.addEventListener('pause', atualizarBotaoVideo);

  // Quem prefere menos movimento começa com o vídeo parado
  if (movimentoReduzido) {
    pausadoPeloUsuario = true;
    video.removeAttribute('autoplay');
    video.pause();
  }

  // Economiza bateria: pausa o vídeo quando o início sai da tela
  new IntersectionObserver(([entrada]) => {
    if (entrada.isIntersecting && !pausadoPeloUsuario) {
      video.play().catch(() => {});
    } else if (!entrada.isIntersecting) {
      video.pause();
    }
  }).observe($('#inicio'));

  atualizarBotaoVideo();

  /* ---------- 2. Destaques ---------- */
  // Os cards levam à página de serviços, que abre o detalhe escolhido
  const listaDestaques = $('#listaDestaques');
  // Na versão Laravel, o endereço da página de serviços vem do HTML.
  const paginaServicos = listaDestaques.dataset.destino || 'paginas/servicos.html';
  const destaques = CLINITRAN.servicos.filter((servico) => servico.destaque);

  listaDestaques.replaceChildren(
    ...destaques.map((servico) => {
      const coluna = criarCardServico(servico, `${paginaServicos}?servico=${servico.id}`);
      coluna.classList.add('revelar');
      return coluna;
    })
  );
  ativarHolofote(listaDestaques);
  observarRevelar(listaDestaques);
})();
