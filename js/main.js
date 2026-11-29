/* ==========================================================
   Clinitran Exames - JavaScript principal (main.js)

   Sumário
    1. Dados do site (serviços, categorias, contato)
    2. Funções auxiliares
    3. Tema claro/escuro
    4. Menu: rolagem, link ativo, barra de progresso e botão topo
    5. Vídeo de fundo
    6. Animações de entrada
    7. Serviços: cards, filtro, busca, efeito holofote e modal
    8. Simulador "Qual exame eu preciso?"
    9. Sobre nós: números animados e figura 3D
   10. Contato: status, horários, copiar endereço e mapa
   11. Formulário: validação, máscara, contador e envio
   12. Inicialização

   Segurança: nenhum texto é inserido com innerHTML. Todo
   conteúdo dinâmico é criado com createElement/textContent,
   o que impede a injeção de código (XSS). A página também
   bloqueia innerHTML pela política Trusted Types (index.html).
   ========================================================== */
(function () {
  'use strict';

  /* ---------- 1. Dados do site ---------- */
  const CONTATO = {
    whatsapp: '5527998330777',
    email: 'contato@clinitran.com.br',
    endereco: 'R. Ettore Dalmaschio, 85 - Vila Nova, Colatina - ES, 29702-140',
    abre: 8,     // 08h
    fecha: 17    // 17h
  };

  const servicos = [
    {
      id: 1,
      titulo: 'Exame médico',
      categoria: 'exames',
      assunto: 'Renovação',
      icone: 'bi-eye',
      resumo: 'Avaliação da visão e da saúde para dirigir com segurança.',
      descricao: 'Exame de aptidão física e mental exigido pelo Detran-ES. A visão é a parte mais importante: se você usa óculos ou lentes de contato, leve-os no dia.',
      itens: ['Acuidade visual, campo visual e visão de cores', 'Medida da pressão arterial', 'Avaliação de coordenação e reflexos', 'Avaliação auditiva para motoristas profissionais'],
      publico: 'todos os motoristas, de A a E'
    },
    {
      id: 2,
      titulo: 'Exame psicotécnico',
      categoria: 'exames',
      assunto: 'Primeira habilitação',
      icone: 'bi-clipboard2-check',
      resumo: 'Avaliação psicológica exigida para dirigir.',
      descricao: 'Avaliação psicológica feita por profissional do trânsito. É obrigatória na primeira habilitação e para quem exerce atividade remunerada ao volante.',
      itens: ['Testes de atenção', 'Testes de memória e raciocínio', 'Entrevista com o(a) psicólogo(a)'],
      publico: 'primeira habilitação e motoristas profissionais'
    },
    {
      id: 3,
      titulo: 'Renovação da CNH',
      categoria: 'habilitacao',
      assunto: 'Renovação',
      icone: 'bi-arrow-repeat',
      resumo: 'Renovação para todas as categorias: A, B, C, D e E.',
      descricao: 'Fazemos os exames necessários para renovar a sua carteira, de moto a carreta, mesmo que ela já esteja vencida.',
      itens: ['Exame médico completo', 'Exame psicotécnico, quando exigido', 'Orientação sobre os próximos passos no Detran-ES'],
      publico: 'motoristas de todas as categorias'
    },
    {
      id: 4,
      titulo: 'Primeira habilitação',
      categoria: 'habilitacao',
      assunto: 'Primeira habilitação',
      icone: 'bi-person-vcard',
      resumo: 'Os exames do início do processo para tirar a sua CNH.',
      descricao: 'Antes das aulas, o futuro motorista precisa ser aprovado nos exames médico e psicotécnico. Explicamos cada etapa.',
      itens: ['Exame médico', 'Exame psicotécnico', 'Orientação sobre as etapas seguintes'],
      publico: 'quem vai tirar a primeira CNH'
    },
    {
      id: 5,
      titulo: 'Adição e mudança de categoria',
      categoria: 'habilitacao',
      assunto: 'Adição ou mudança de categoria',
      icone: 'bi-truck',
      resumo: 'Para quem quer pilotar moto ou dirigir caminhão, ônibus e carreta.',
      descricao: 'Exames para incluir uma categoria na sua CNH (por exemplo, de B para AB) ou mudar para uma categoria profissional (C, D ou E).',
      itens: ['Exame médico', 'Exame psicotécnico, quando exigido', 'Orientação sobre o exame toxicológico (C, D e E)'],
      publico: 'motoristas que querem uma nova categoria'
    },
    {
      id: 6,
      titulo: 'Orientação completa',
      categoria: 'orientacao',
      assunto: 'Dúvidas',
      icone: 'bi-info-circle',
      resumo: 'Ajudamos em todo o processo, até com a carteira vencida.',
      descricao: 'Nossa equipe explica o passo a passo e o que levar no dia, para você não perder a viagem. Confirme sempre as exigências atuais no site do Detran-ES.',
      itens: ['O que fazer com a CNH vencida', 'Documentos necessários', 'Exame toxicológico para C, D e E'],
      publico: 'qualquer motorista com dúvidas'
    }
  ];

  const nomesCategorias = {
    exames: 'Exames',
    habilitacao: 'Habilitação',
    orientacao: 'Orientação'
  };

  /* ---------- 2. Funções auxiliares ---------- */
  const $ = (seletor, base = document) => base.querySelector(seletor);
  const $$ = (seletor, base = document) => Array.from(base.querySelectorAll(seletor));

  const movimentoReduzido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Cria um elemento com classes e texto (sempre como texto, nunca como HTML)
  function criar(tag, classes = '', texto = '') {
    const elemento = document.createElement(tag);
    if (classes) elemento.className = classes;
    if (texto) elemento.textContent = texto;
    return elemento;
  }

  // Cria um ícone do Bootstrap Icons
  function icone(nome, extra = '') {
    const i = criar('i', `bi ${nome} ${extra}`.trim());
    i.setAttribute('aria-hidden', 'true');
    return i;
  }

  // Remove acentos e deixa minúsculo (para a busca)
  function normalizar(texto) {
    return texto.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();
  }

  // Remove caracteres de controle invisíveis digitados ou colados
  function limparTexto(texto, permitirQuebra = false) {
    const padrao = permitirQuebra ? /[\u0000-\u0009\u000B-\u001F\u007F]/g : /[\u0000-\u001F\u007F]/g;
    return texto.replace(padrao, ' ').trim();
  }

  // Converte "2026-11-20" em "20/11/2026"
  function formatarData(dataISO) {
    if (!dataISO) return '';
    const [ano, mes, dia] = dataISO.split('-');
    return `${dia}/${mes}/${ano}`;
  }

  // Data de hoje no formato do <input type="date"> (aaaa-mm-dd)
  function hojeISO() {
    const hoje = new Date();
    return [
      hoje.getFullYear(),
      String(hoje.getMonth() + 1).padStart(2, '0'),
      String(hoje.getDate()).padStart(2, '0')
    ].join('-');
  }

  // Aviso rápido (toast do Bootstrap)
  function avisar(texto) {
    $('#toastTexto').textContent = texto;
    bootstrap.Toast.getOrCreateInstance($('#toastAviso')).show();
  }

  /* ---------- 3. Tema claro/escuro ---------- */
  const raiz = document.documentElement;
  const btnTema = $('#btnTema');

  function atualizarBotaoTema() {
    const escuro = raiz.getAttribute('data-bs-theme') === 'dark';
    btnTema.replaceChildren(icone(escuro ? 'bi-sun' : 'bi-moon-stars'));
    btnTema.setAttribute('aria-label', escuro ? 'Ativar tema claro' : 'Ativar tema escuro');
  }

  btnTema.addEventListener('click', () => {
    const novoTema = raiz.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    raiz.setAttribute('data-bs-theme', novoTema);
    try {
      localStorage.setItem('clinitran-tema', novoTema);
    } catch (erro) {
      // Sem localStorage, o tema vale só para esta visita.
    }
    atualizarBotaoTema();
    avisar(novoTema === 'dark' ? 'Tema escuro ativado' : 'Tema claro ativado');
  });

  /* ---------- 4. Menu, progresso e botão topo ---------- */
  const menu = $('#menu');
  const menuLinks = $('#menuLinks');
  const barraProgresso = $('#barraProgresso');
  const btnTopo = $('#btnTopo');
  const linksMenu = $$('.navbar-vidro .nav-link');

  function aoRolar() {
    const posicao = window.scrollY;
    const alturaTotal = document.documentElement.scrollHeight - window.innerHeight;

    menu.classList.toggle('rolando', posicao > 40);
    btnTopo.classList.toggle('visivel', posicao > 500);
    barraProgresso.style.transform = `scaleX(${alturaTotal > 0 ? posicao / alturaTotal : 0})`;
  }

  window.addEventListener('scroll', aoRolar, { passive: true });
  btnTopo.addEventListener('click', () => window.scrollTo({ top: 0, behavior: movimentoReduzido ? 'auto' : 'smooth' }));

  // Destaca no menu a seção que está no meio da tela
  function marcarLinkAtivo(id) {
    const link = linksMenu.find((l) => l.getAttribute('href') === '#' + id);
    if (!link) return; // seção sem link no menu (ex.: Dúvidas)

    linksMenu.forEach((l) => {
      l.classList.remove('active');
      l.removeAttribute('aria-current');
    });
    link.classList.add('active');
    link.setAttribute('aria-current', 'page');
  }

  const observadorSecoes = new IntersectionObserver((entradas) => {
    entradas.forEach((entrada) => {
      if (entrada.isIntersecting) marcarLinkAtivo(entrada.target.id);
    });
  }, { rootMargin: '-45% 0px -50% 0px' });

  $$('main section[id]').forEach((secao) => observadorSecoes.observe(secao));

  // No celular, fecha o menu ao escolher um link
  $$('a', menuLinks).forEach((link) => {
    link.addEventListener('click', () => {
      if (menuLinks.classList.contains('show')) {
        bootstrap.Collapse.getOrCreateInstance(menuLinks).hide();
      }
    });
  });

  /* ---------- 5. Vídeo de fundo ---------- */
  const video = $('#heroVideo');
  const btnVideo = $('#btnVideo');
  let videoPausadoPeloUsuario = false;

  function atualizarBotaoVideo() {
    const pausado = video.paused;
    btnVideo.setAttribute('aria-pressed', String(pausado));
    $('i', btnVideo).className = pausado ? 'bi bi-play-fill' : 'bi bi-pause-fill';
    $('.btn-video-texto', btnVideo).textContent = pausado ? 'Reproduzir animação' : 'Pausar animação';
  }

  btnVideo.addEventListener('click', () => {
    if (video.paused) {
      videoPausadoPeloUsuario = false;
      video.play().catch(() => {});
    } else {
      videoPausadoPeloUsuario = true;
      video.pause();
    }
  });

  video.addEventListener('play', atualizarBotaoVideo);
  video.addEventListener('pause', atualizarBotaoVideo);

  // Quem prefere menos movimento começa com o vídeo parado
  if (movimentoReduzido) {
    videoPausadoPeloUsuario = true;
    video.removeAttribute('autoplay');
    video.pause();
  }

  // Economiza bateria: pausa o vídeo quando o início sai da tela
  new IntersectionObserver(([entrada]) => {
    if (entrada.isIntersecting && !videoPausadoPeloUsuario) {
      video.play().catch(() => {});
    } else if (!entrada.isIntersecting) {
      video.pause();
    }
  }).observe($('#inicio'));

  /* ---------- 6. Animações de entrada ---------- */
  const observadorRevelar = new IntersectionObserver((entradas) => {
    entradas.forEach((entrada) => {
      if (entrada.isIntersecting) {
        entrada.target.classList.add('visivel');
        observadorRevelar.unobserve(entrada.target);
      }
    });
  }, { threshold: 0.12 });

  $$('.revelar').forEach((elemento) => observadorRevelar.observe(elemento));

  /* ---------- 7. Serviços ---------- */
  const listaServicos = $('#listaServicos');
  const botoesFiltro = $$('.btn-filtro');
  const campoBusca = $('#buscaServico');
  const resultadoBusca = $('#resultadoBusca');
  let categoriaAtual = 'todos';

  // Cria o card de um serviço a partir do objeto de dados
  function criarCard(servico) {
    const coluna = criar('div', 'col-12 col-md-6 col-lg-4');
    const card = criar('article', 'card card-servico h-100');
    const corpo = criar('div', 'card-body d-flex flex-column');

    const caixaIcone = criar('span', 'card-icone');
    caixaIcone.append(icone(servico.icone));

    const botao = criar('button', 'btn btn-contorno mt-auto btn-detalhes', 'Saiba mais ');
    botao.type = 'button';
    botao.dataset.id = servico.id;
    botao.setAttribute('aria-label', `Saiba mais sobre ${servico.titulo}`);
    botao.append(icone('bi-arrow-right'));

    corpo.append(
      caixaIcone,
      criar('span', 'etiqueta', nomesCategorias[servico.categoria]),
      criar('h3', 'card-title', servico.titulo),
      criar('p', 'card-text', servico.resumo),
      botao
    );
    card.append(corpo);
    coluna.append(card);
    return coluna;
  }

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
      listaServicos.replaceChildren(...filtrados.map(criarCard));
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

  // Efeito "holofote": a luz do card acompanha o ponteiro do mouse
  listaServicos.addEventListener('pointermove', (evento) => {
    const card = evento.target.closest('.card-servico');
    if (!card) return;
    const area = card.getBoundingClientRect();
    card.style.setProperty('--x', `${evento.clientX - area.left}px`);
    card.style.setProperty('--y', `${evento.clientY - area.top}px`);
  });

  // Modal com os detalhes do serviço
  const modalServico = new bootstrap.Modal($('#modalServico'));
  let servicoSelecionado = null;

  function abrirDetalhes(id) {
    servicoSelecionado = servicos.find((s) => s.id === id);
    if (!servicoSelecionado) return;

    $('#modalServicoTitulo').textContent = servicoSelecionado.titulo;
    $('#modalServicoDescricao').textContent = servicoSelecionado.descricao;
    $('#modalServicoPublico').textContent = servicoSelecionado.publico;
    $('#modalServicoIcone').replaceChildren(icone(servicoSelecionado.icone));
    $('#modalServicoItens').replaceChildren(...servicoSelecionado.itens.map((item) => criar('li', '', item)));

    modalServico.show();
  }

  // Delegação de eventos: os cards são criados depois, então escutamos a lista
  listaServicos.addEventListener('click', (evento) => {
    const botao = evento.target.closest('.btn-detalhes');
    if (botao) abrirDetalhes(Number(botao.dataset.id));
  });

  $('#btnAgendarServico').addEventListener('click', () => {
    modalServico.hide();
    preencherContato(servicoSelecionado.assunto, `Olá! Gostaria de agendar: ${servicoSelecionado.titulo}.`);
  });

  /* ---------- 8. Simulador "Qual exame eu preciso?" ---------- */
  const formSimulador = $('#formSimulador');
  const resultadoSimulador = $('#resultadoSimulador');
  const campoNascimento = $('#simNascimento');
  const chaveRemunerada = $('#simRemunerada');

  // Categorias que fazem sentido em cada situação
  const categoriasPermitidas = {
    renovacao: ['A', 'B', 'C', 'D', 'E'],
    primeira: ['A', 'B'],
    adicao: ['A', 'B'],
    mudanca: ['C', 'D', 'E']
  };

  const dicasCategoria = {
    A: 'Categoria A: motos, motonetas e triciclos.',
    B: 'Categoria B: carros de passeio e utilitários pequenos.',
    C: 'Categoria C: caminhões. É preciso ter a categoria B.',
    D: 'Categoria D: ônibus e vans. É preciso ter 21 anos ou mais.',
    E: 'Categoria E: carretas e veículos com reboque. É preciso ter 21 anos ou mais.'
  };

  const nomesSituacao = {
    renovacao: 'Renovação da CNH',
    primeira: 'Primeira habilitação',
    adicao: 'Adição de categoria',
    mudanca: 'Mudança de categoria'
  };

  const assuntoPorSituacao = {
    renovacao: 'Renovação',
    primeira: 'Primeira habilitação',
    adicao: 'Adição ou mudança de categoria',
    mudanca: 'Adição ou mudança de categoria'
  };

  function lerSimulador() {
    return {
      situacao: $('input[name="situacao"]:checked', formSimulador).value,
      categoria: $('input[name="categoria"]:checked', formSimulador).value,
      remunerada: chaveRemunerada.checked,
      nascimento: campoNascimento.value
    };
  }

  // Habilita só as categorias válidas para a situação escolhida
  function ajustarCategorias() {
    const { situacao } = lerSimulador();
    const permitidas = categoriasPermitidas[situacao];
    const radios = $$('input[name="categoria"]', formSimulador);

    radios.forEach((radio) => {
      radio.disabled = !permitidas.includes(radio.value);
    });

    const marcada = radios.find((r) => r.checked);
    if (!marcada || marcada.disabled) {
      radios.find((r) => r.value === permitidas[0]).checked = true;
    }
  }

  // Calcula a idade completa a partir da data de nascimento
  function calcularIdade(dataISO) {
    const nascimento = new Date(dataISO + 'T00:00:00');
    const hoje = new Date();
    let idade = hoje.getFullYear() - nascimento.getFullYear();
    const aindaNaoFezAniversario =
      hoje.getMonth() < nascimento.getMonth() ||
      (hoje.getMonth() === nascimento.getMonth() && hoje.getDate() < nascimento.getDate());
    if (aindaNaoFezAniversario) idade--;
    return idade;
  }

  // Validade da CNH conforme a idade (Código de Trânsito, art. 147)
  function anosDeValidade(idade) {
    if (idade < 50) return 10;
    if (idade < 70) return 5;
    return 3;
  }

  // Valida a data de nascimento: retorna '' se estiver correta ou o texto do erro
  function erroNascimento(dataISO) {
    if (!dataISO) return '';
    const idade = calcularIdade(dataISO);
    if (Number.isNaN(idade)) return 'Data inválida.';
    if (dataISO > hojeISO()) return 'A data não pode estar no futuro.';
    if (idade > 110) return 'Confira o ano de nascimento.';
    if (idade < 18) return 'É preciso ter pelo menos 18 anos para dirigir.';
    return '';
  }

  function criarEtapa(nomeIcone, titulo, detalhe, opcional = false) {
    const li = criar('li', opcional ? 'opcional' : '');
    const bolinha = criar('span', 'roteiro-icone');
    bolinha.append(icone(nomeIcone));
    const texto = criar('div');
    texto.append(criar('strong', '', titulo), criar('small', '', detalhe));
    li.append(bolinha, texto);
    return li;
  }

  // Monta o roteiro de acordo com as respostas
  function atualizarSimulador() {
    const dados = lerSimulador();
    const erro = erroNascimento(dados.nascimento);
    const profissional = ['C', 'D', 'E'].includes(dados.categoria);

    $('#dicaCategoria').textContent = dicasCategoria[dados.categoria];
    campoNascimento.classList.toggle('is-invalid', erro !== '');
    $('#erroNascimento').textContent = erro;

    const etapas = [];

    etapas.push(criarEtapa('bi-eye', 'Exame médico',
      'Visão, pressão arterial, coordenação e reflexos. Leve seus óculos ou lentes, se usar.'));

    if (dados.situacao === 'primeira' || dados.remunerada) {
      etapas.push(criarEtapa('bi-clipboard2-check', 'Exame psicotécnico',
        dados.situacao === 'primeira' ? 'Obrigatório na primeira habilitação.' : 'Obrigatório para quem exerce atividade remunerada.'));
    } else if (dados.situacao === 'adicao' || dados.situacao === 'mudanca') {
      etapas.push(criarEtapa('bi-clipboard2-check', 'Exame psicotécnico (pode ser exigido)',
        'Confirmamos no atendimento se ele é necessário no seu caso.', true));
    }

    if (profissional) {
      etapas.push(criarEtapa('bi-droplet-half', 'Exame toxicológico',
        'Exigido para C, D e E. É feito em laboratório credenciado e nós orientamos você.', true));
    }

    etapas.push(criarEtapa('bi-folder2-open', 'Documentos',
      dados.situacao === 'primeira'
        ? 'Documento oficial com foto, CPF e comprovante de residência.'
        : 'Documento oficial com foto, CPF, comprovante de residência e a CNH atual.'));

    etapas.push(criarEtapa('bi-flag', 'Próximo passo',
      dados.situacao === 'primeira'
        ? 'Aulas teóricas e práticas na autoescola e provas do Detran-ES.'
        : 'Concluir o processo no Detran-ES, com o resultado dos exames.'));

    const roteiro = criar('ol', 'roteiro');
    roteiro.append(...etapas);

    const blocos = [roteiro];

    // Avisos de idade para D e E
    if (!erro && dados.nascimento && ['D', 'E'].includes(dados.categoria) && calcularIdade(dados.nascimento) < 21) {
      const alerta = criar('p', 'alert alert-warning mt-3 mb-0', 'Atenção: as categorias D e E exigem idade mínima de 21 anos.');
      blocos.push(alerta);
    }

    // Caixa com a validade estimada
    const caixa = criar('div', 'validade');
    caixa.append(icone('bi-calendar2-check'));
    const textoValidade = criar('div');

    if (dados.situacao === 'primeira') {
      textoValidade.append(
        criar('strong', '', 'Permissão para Dirigir'),
        criar('div', '', 'Na primeira habilitação você recebe a PPD, válida por 1 ano.')
      );
    } else if (!dados.nascimento || erro) {
      textoValidade.append(
        criar('strong', '', 'Validade da CNH'),
        criar('div', '', 'Informe a data de nascimento para calcular.')
      );
    } else {
      const idade = calcularIdade(dados.nascimento);
      const anos = anosDeValidade(idade);
      const vencimento = new Date();
      vencimento.setFullYear(vencimento.getFullYear() + anos);
      const mesAno = vencimento.toLocaleDateString('pt-BR', { month: 'long', year: 'numeric' });

      textoValidade.append(
        criar('strong', '', `${anos} anos`),
        criar('div', '', `Com ${idade} anos, a nova CNH deve valer até ${mesAno} (se o exame for feito hoje).`)
      );
    }

    caixa.append(textoValidade);
    blocos.push(caixa);

    resultadoSimulador.replaceChildren(...blocos);
  }

  // Evento change: qualquer resposta alterada atualiza o roteiro
  formSimulador.addEventListener('change', (evento) => {
    if (evento.target.name === 'situacao') ajustarCategorias();
    atualizarSimulador();
  });

  formSimulador.addEventListener('submit', (evento) => evento.preventDefault());
  campoNascimento.max = hojeISO();

  $('#btnUsarSimulacao').addEventListener('click', () => {
    const dados = lerSimulador();
    const extra = dados.remunerada ? ', com atividade remunerada' : '';
    preencherContato(
      assuntoPorSituacao[dados.situacao],
      `Olá! Fiz a simulação no site: ${nomesSituacao[dados.situacao]}, categoria ${dados.categoria}${extra}. Gostaria de agendar.`
    );
  });

  /* ---------- 9. Sobre nós ---------- */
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

  // Figura da clínica inclina levemente acompanhando o mouse (efeito 3D)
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

  /* ---------- 10. Contato: status, horários, endereço e mapa ---------- */
  const nomesDias = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];

  function diaUtil(dia) {
    return dia >= 1 && dia <= 5;
  }

  // Descreve quando a clínica abre de novo
  function proximaAbertura(agora) {
    const hora = agora.getHours() + agora.getMinutes() / 60;
    if (diaUtil(agora.getDay()) && hora < CONTATO.abre) return 'abrimos hoje às 8h';

    for (let i = 1; i <= 7; i++) {
      const dia = (agora.getDay() + i) % 7;
      if (diaUtil(dia)) return i === 1 ? 'abrimos amanhã às 8h' : `abrimos ${nomesDias[dia]} às 8h`;
    }
    return '';
  }

  function atualizarStatus() {
    const agora = new Date();
    const hora = agora.getHours() + agora.getMinutes() / 60;
    const aberto = diaUtil(agora.getDay()) && hora >= CONTATO.abre && hora < CONTATO.fecha;
    const texto = aberto ? 'Aberto agora · atendemos até as 17h' : `Fechado agora · ${proximaAbertura(agora)}`;

    ['#statusHero', '#statusContato'].forEach((seletor) => {
      const status = $(seletor);
      status.classList.toggle('aberto', aberto);
      status.classList.toggle('fechado', !aberto);
      $('.status-texto', status).textContent = texto;
    });

    // Destaca a linha de horário do dia atual
    $$('#listaHorarios li').forEach((linha) => {
      const dias = linha.dataset.dias.split(',').map(Number);
      linha.classList.toggle('hoje', dias.includes(agora.getDay()));
    });
  }

  // Copiar endereço para a área de transferência
  $('#btnCopiarEndereco').addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(CONTATO.endereco);
      avisar('Endereço copiado!');
    } catch (erro) {
      avisar('Não foi possível copiar. Selecione o endereço manualmente.');
    }
  });

  // Mapa do Google carregado só quando o visitante pede (privacidade e desempenho)
  $('#btnMapa').addEventListener('click', () => {
    const area = $('#mapaArea');
    const mapa = criar('iframe', 'mapa');
    mapa.title = 'Mapa com a localização da Clinitran Exames';
    mapa.src = 'https://www.google.com/maps?q=' + encodeURIComponent(CONTATO.endereco) + '&output=embed';
    mapa.loading = 'lazy';
    mapa.referrerPolicy = 'strict-origin-when-cross-origin';
    mapa.setAttribute('sandbox', 'allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox');
    area.classList.add('carregado');
    area.replaceChildren(mapa);
  });

  /* ---------- 11. Formulário de contato ---------- */
  const form = $('#formContato');
  const alerta = $('#alertaFormulario');
  const btnEnviar = $('#btnEnviar');
  const contador = $('#contadorMensagem');
  const grupoData = $('#grupoData');
  const INTERVALO_ENVIO = 15000; // anti-spam: 15 segundos entre envios
  let ultimoEnvio = 0;

  const campos = {
    nome: $('#nome'),
    email: $('#email'),
    telefone: $('#telefone'),
    assunto: $('#assunto'),
    dataPreferida: $('#dataPreferida'),
    mensagem: $('#mensagem'),
    aceite: $('#aceite')
  };

  // Cada regra retorna '' quando o valor está correto ou o texto do erro
  const regras = {
    nome(valor) {
      const nome = limparTexto(valor);
      if (nome === '') return 'Informe seu nome.';
      if (!/^[A-Za-zÀ-ÖØ-öø-ÿ' -]+$/.test(nome)) return 'Use apenas letras no nome.';
      if (nome.split(/\s+/).length < 2) return 'Informe nome e sobrenome.';
      return '';
    },
    email(valor) {
      const email = valor.trim();
      if (email === '') return 'Informe seu e-mail.';
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) return 'Digite um e-mail válido (ex.: nome@email.com).';
      return '';
    },
    telefone(valor) {
      const numeros = valor.replace(/\D/g, '');
      if (numeros === '') return 'Informe seu telefone.';
      if (numeros.length < 10) return 'Informe o DDD e o número.';
      if (Number(numeros.slice(0, 2)) < 11) return 'DDD inválido.';
      if (numeros.length === 11 && numeros[2] !== '9') return 'Celular deve começar com 9 após o DDD.';
      return '';
    },
    assunto(valor) {
      return valor === '' ? 'Selecione um assunto.' : '';
    },
    dataPreferida(valor) {
      if (grupoData.classList.contains('d-none')) return '';
      if (valor === '') return 'Escolha uma data de preferência.';
      const escolhida = new Date(valor + 'T00:00:00');
      if (Number.isNaN(escolhida.getTime())) return 'Data inválida.';
      if (valor < hojeISO()) return 'A data não pode estar no passado.';
      if (!diaUtil(escolhida.getDay())) return 'Atendemos apenas de segunda a sexta.';
      return '';
    },
    mensagem(valor) {
      if (limparTexto(valor, true).length < 10) return 'A mensagem deve ter pelo menos 10 caracteres.';
      return '';
    },
    aceite() {
      return campos.aceite.checked ? '' : 'É necessário aceitar a Política de Privacidade.';
    }
  };

  // Mostra ou limpa o erro de um campo
  function validarCampo(nome) {
    const campo = campos[nome];
    const erro = regras[nome](campo.value);
    campo.classList.toggle('is-invalid', erro !== '');
    campo.classList.toggle('is-valid', erro === '' && campo.type !== 'checkbox');
    campo.setAttribute('aria-invalid', String(erro !== ''));
    $('#erro-' + nome).textContent = erro;
    return erro === '';
  }

  function validarFormulario() {
    // Valida todos (sem parar no primeiro) para mostrar todos os erros de uma vez
    return Object.keys(campos).map(validarCampo).every(Boolean);
  }

  // Valida ao sair do campo e, se já houver erro, enquanto digita
  Object.keys(campos).forEach((nome) => {
    const campo = campos[nome];
    campo.addEventListener('blur', () => validarCampo(nome));
    campo.addEventListener('input', () => {
      if (campo.classList.contains('is-invalid')) validarCampo(nome);
    });
  });
  campos.aceite.addEventListener('change', () => validarCampo('aceite'));

  // Máscara de telefone: (27) 99999-9999 ou (27) 3120-3502
  campos.telefone.addEventListener('input', () => {
    const n = campos.telefone.value.replace(/\D/g, '').slice(0, 11);
    let formatado = n;

    if (n.length > 10) {
      formatado = `(${n.slice(0, 2)}) ${n.slice(2, 7)}-${n.slice(7)}`;
    } else if (n.length > 6) {
      formatado = `(${n.slice(0, 2)}) ${n.slice(2, 6)}-${n.slice(6)}`;
    } else if (n.length > 2) {
      formatado = `(${n.slice(0, 2)}) ${n.slice(2)}`;
    } else if (n.length > 0) {
      formatado = `(${n}`;
    }
    campos.telefone.value = formatado;
  });

  // Contador de caracteres da mensagem
  function atualizarContador() {
    const total = campos.mensagem.value.length;
    contador.textContent = `${total}/500`;
    contador.classList.toggle('limite', total >= 450);
  }
  campos.mensagem.addEventListener('input', atualizarContador);

  // Evento change: o campo de data só aparece quando o assunto é um exame
  campos.assunto.addEventListener('change', () => {
    const precisaData = !['', 'Dúvidas', 'Outro'].includes(campos.assunto.value);
    grupoData.classList.toggle('d-none', !precisaData);
    campos.dataPreferida.required = precisaData;
    if (!precisaData) {
      campos.dataPreferida.value = '';
      campos.dataPreferida.classList.remove('is-invalid', 'is-valid');
    }
    validarCampo('assunto');
  });

  campos.dataPreferida.min = hojeISO();

  // Preenche o formulário a partir do modal ou do simulador e leva o usuário até ele
  function preencherContato(assunto, mensagem) {
    campos.assunto.value = assunto;
    campos.assunto.dispatchEvent(new Event('change'));
    campos.mensagem.value = mensagem;
    atualizarContador();
    validarCampo('mensagem');

    $('#contato').scrollIntoView({ behavior: movimentoReduzido ? 'auto' : 'smooth' });
    campos.nome.focus({ preventScroll: true });
    avisar('Formulário preenchido. Complete seus dados.');
  }

  // Monta a mensagem que será enviada à clínica
  function montarMensagem(dados) {
    const linhas = [
      'Olá! Vim pelo site da Clinitran e gostaria de atendimento.',
      '',
      `Nome: ${dados.nome}`,
      `E-mail: ${dados.email}`,
      `Telefone: ${dados.telefone}`,
      `Assunto: ${dados.assunto}`
    ];
    if (dados.dataPreferida) linhas.push(`Data de preferência: ${formatarData(dados.dataPreferida)}`);
    linhas.push('', `Mensagem: ${dados.mensagem}`);
    return linhas.join('\n');
  }

  // Cria o link do WhatsApp ou do e-mail com o texto codificado (encodeURIComponent)
  function criarLinkEnvio(canal, dados) {
    const texto = montarMensagem(dados);
    if (canal === 'email') {
      const assunto = `Contato pelo site - ${dados.assunto}`;
      return `mailto:${CONTATO.email}?subject=${encodeURIComponent(assunto)}&body=${encodeURIComponent(texto)}`;
    }
    return `https://wa.me/${CONTATO.whatsapp}?text=${encodeURIComponent(texto)}`;
  }

  function mostrarAlerta(tipo, titulo, conteudo = []) {
    alerta.className = `alert alert-${tipo}`;
    alerta.replaceChildren(criar('strong', 'd-block', titulo), ...conteudo);
    alerta.focus();
  }

  function limparFormulario() {
    form.reset();
    Object.values(campos).forEach((campo) => {
      campo.classList.remove('is-valid', 'is-invalid');
      campo.removeAttribute('aria-invalid');
    });
    grupoData.classList.add('d-none');
    atualizarContador();
  }

  // Envio (evento submit)
  form.addEventListener('submit', (evento) => {
    evento.preventDefault();

    // Honeypot preenchido = robô: finge que deu certo e não faz nada
    if ($('#empresaSite').value !== '') {
      limparFormulario();
      return;
    }

    if (!validarFormulario()) {
      mostrarAlerta('danger', 'Verifique os campos destacados em vermelho.');
      $('.is-invalid', form).focus();
      return;
    }

    const agora = Date.now();
    if (agora - ultimoEnvio < INTERVALO_ENVIO) {
      const segundos = Math.ceil((INTERVALO_ENVIO - (agora - ultimoEnvio)) / 1000);
      mostrarAlerta('warning', `Aguarde ${segundos} segundos antes de preparar outra mensagem.`);
      return;
    }
    ultimoEnvio = agora;

    const dados = {
      nome: limparTexto(campos.nome.value),
      email: campos.email.value.trim(),
      telefone: campos.telefone.value,
      assunto: campos.assunto.value,
      dataPreferida: campos.dataPreferida.value,
      mensagem: limparTexto(campos.mensagem.value, true)
    };
    const canal = $('input[name="canal"]:checked', form).value;
    const primeiroNome = dados.nome.split(' ')[0];

    // Resumo do que será enviado (montado como texto, sem HTML)
    const resumo = criar('ul', 'resumo-envio');
    resumo.append(
      criar('li', '', `Assunto: ${dados.assunto}`),
      criar('li', '', `Telefone: ${dados.telefone}`)
    );
    if (dados.dataPreferida) resumo.append(criar('li', '', `Data de preferência: ${formatarData(dados.dataPreferida)}`));

    const link = criar('a', canal === 'email' ? 'btn btn-marca' : 'btn btn-whatsapp');
    link.href = criarLinkEnvio(canal, dados);
    if (canal !== 'email') {
      link.target = '_blank';
      link.rel = 'noopener noreferrer';
    }
    link.append(icone(canal === 'email' ? 'bi-envelope' : 'bi-whatsapp', 'me-1'), canal === 'email' ? 'Abrir meu e-mail' : 'Abrir o WhatsApp');
    link.addEventListener('click', () => {
      limparFormulario();
      avisar('Obrigado! Agora é só enviar a mensagem.');
    });

    mostrarAlerta('success', `Tudo certo, ${primeiroNome}! Sua mensagem está pronta.`, [
      criar('span', '', 'Confira o resumo e toque no botão para enviá-la à clínica:'),
      resumo,
      link
    ]);
  });

  /* ---------- 12. Inicialização ---------- */
  $('#anoAtual').textContent = new Date().getFullYear();
  atualizarBotaoTema();
  atualizarBotaoVideo();
  exibirServicos();
  ajustarCategorias();
  atualizarSimulador();
  atualizarStatus();
  setInterval(atualizarStatus, 60000);
  aoRolar();
})();
