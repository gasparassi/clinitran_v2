/* ==========================================================
   Clinitran Exames - inicio.js (página inicial)
   Destaques: cards dos principais serviços
   (o botão de pausar o vídeo agora é um link; ver PreferenciasController)
   ========================================================== */
(function () {
  'use strict';

  const { $, criarCardServico, ativarHolofote, observarRevelar } = window.Clinitran;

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
