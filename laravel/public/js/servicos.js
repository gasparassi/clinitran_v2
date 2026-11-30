/* ==========================================================
   Clinitran Exames - servicos.js (página de serviços)
   1. Cards com filtro por categoria e busca
   2. Modal de detalhes ("Quero agendar" leva ao contato)
   3. Abertura direta de um serviço vindo da página inicial
   ========================================================== */
(function () {
  'use strict';

  const { $, $$, criar, icone, normalizar, linkContato, criarCardServico, ativarHolofote } = window.Clinitran;
  const { servicos } = CLINITRAN;

  /* ---------- 1. Cards, filtro e busca ---------- */
  const listaServicos = $('#listaServicos');
  const botoesFiltro = $$('.btn-filtro');
  const campoBusca = $('#buscaServico');
  const resultadoBusca = $('#resultadoBusca');
  let categoriaAtual = 'todos';

  // Mostra os serviços conforme a categoria e o texto pesquisado
  function exibirServicos() {
    const termo = normalizar(campoBusca.value);

    const filtrados = servicos.filter((servico) => {
      const daCategoria = categoriaAtual === 'todos' || servico.categoria === categoriaAtual;
      const textoServico = normalizar(`${servico.titulo} ${servico.resumo} ${servico.itens.join(' ')}`);
      return daCategoria && textoServico.includes(termo);
    });

    if (filtrados.length === 0) {
      const vazio = criar('div', 'col-12');
      const aviso = criar('p', 'sem-resultados', 'Nenhum serviço encontrado. Tente outra palavra ou categoria.');
      aviso.prepend(icone('bi-search'));
      vazio.append(aviso);
      listaServicos.replaceChildren(vazio);
    } else {
      listaServicos.replaceChildren(...filtrados.map((servico) => criarCardServico(servico)));
    }

    resultadoBusca.textContent = `${filtrados.length} serviço(s) encontrado(s).`;
  }

  botoesFiltro.forEach((botao) => {
    botao.addEventListener('click', () => {
      botoesFiltro.forEach((b) => {
        b.classList.remove('ativo');
        b.setAttribute('aria-pressed', 'false');
      });
      botao.classList.add('ativo');
      botao.setAttribute('aria-pressed', 'true');
      categoriaAtual = botao.dataset.categoria;
      exibirServicos();
    });
  });

  campoBusca.addEventListener('input', exibirServicos);
  ativarHolofote(listaServicos);

  /* ---------- 2. Modal de detalhes ---------- */
  const modalServico = new bootstrap.Modal($('#modalServico'));

  function abrirDetalhes(id) {
    const servico = servicos.find((s) => s.id === id);
    if (!servico) return;

    $('#modalServicoTitulo').textContent = servico.titulo;
    $('#modalServicoDescricao').textContent = servico.descricao;
    $('#modalServicoPublico').textContent = servico.publico;
    $('#modalServicoIcone').replaceChildren(icone(servico.icone));
    $('#modalServicoItens').replaceChildren(...servico.itens.map((item) => criar('li', '', item)));

    // "Quero agendar" leva à página de contato com o formulário preenchido
    // (na versão Laravel, o endereço da página de contato vem do HTML)
    const botaoAgendar = $('#btnAgendarServico');
    botaoAgendar.href = linkContato(botaoAgendar.dataset.destino || 'contato.html', servico.assunto, `Olá! Gostaria de agendar: ${servico.titulo}.`);

    modalServico.show();
  }

  // Delegação de eventos: os cards são criados depois, então escutamos a lista
  listaServicos.addEventListener('click', (evento) => {
    const botao = evento.target.closest('.btn-detalhes');
    if (botao) abrirDetalhes(Number(botao.dataset.id));
  });

  /* ---------- 3. Inicialização ---------- */
  exibirServicos();

  // Vindo da página inicial (servicos.html?servico=2): abre o detalhe do serviço
  const idPedido = Number(new URLSearchParams(window.location.search).get('servico'));
  if (Number.isInteger(idPedido) && servicos.some((s) => s.id === idPedido)) {
    abrirDetalhes(idPedido);
  }
})();
