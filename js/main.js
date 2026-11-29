/* ==========================================================
   Clinitran Exames - main.js (comum a todas as páginas)

   Sumário
    1. Funções auxiliares (usadas também pelos scripts das páginas)
    2. Tema claro/escuro
    3. Menu, barra de progresso e botão topo
    4. Animações de entrada
    5. Status "aberto/fechado" e horário do dia
    6. Card de serviço (usado no Início e em Serviços)
    7. Inicialização

   Cada página carrega, depois deste arquivo, o seu próprio
   script (inicio.js, servicos.js, simulador.js, sobre.js ou
   contato.js), que usa as funções de window.Clinitran.

   Segurança: nenhum texto é inserido com innerHTML. Todo
   conteúdo dinâmico é criado com createElement/textContent,
   o que impede a injeção de código (XSS). A página também
   bloqueia innerHTML pela política Trusted Types.
   ========================================================== */
(function () {
  'use strict';

  /* ---------- 1. Funções auxiliares ---------- */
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

  // Remove acentos e deixa minúsculo (para buscas)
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

  function diaUtil(dia) {
    return dia >= 1 && dia <= 5;
  }

  // Monta o endereço da página de contato já com assunto e mensagem
  // (usado pelo modal de serviços e pelo simulador)
  function linkContato(caminho, assunto, mensagem) {
    const parametros = new URLSearchParams({ assunto, mensagem });
    return `${caminho}?${parametros.toString()}`;
  }

  // Aviso rápido (toast do Bootstrap)
  function avisar(texto) {
    $('#toastTexto').textContent = texto;
    bootstrap.Toast.getOrCreateInstance($('#toastAviso')).show();
  }

  /* ---------- 2. Tema claro/escuro ---------- */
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

  /* ---------- 3. Menu, progresso e botão topo ---------- */
  const menu = $('#menu');
  const menuLinks = $('#menuLinks');
  const barraProgresso = $('#barraProgresso');
  const btnTopo = $('#btnTopo');

  function aoRolar() {
    const posicao = window.scrollY;
    const alturaTotal = document.documentElement.scrollHeight - window.innerHeight;

    menu.classList.toggle('rolando', posicao > 40);
    btnTopo.classList.toggle('visivel', posicao > 500);
    barraProgresso.style.transform = `scaleX(${alturaTotal > 0 ? posicao / alturaTotal : 0})`;
  }

  window.addEventListener('scroll', aoRolar, { passive: true });
  btnTopo.addEventListener('click', () => window.scrollTo({ top: 0, behavior: movimentoReduzido ? 'auto' : 'smooth' }));

  // No celular, fecha o menu ao escolher um link
  $$('a', menuLinks).forEach((link) => {
    link.addEventListener('click', () => {
      if (menuLinks.classList.contains('show')) {
        bootstrap.Collapse.getOrCreateInstance(menuLinks).hide();
      }
    });
  });

  /* ---------- 4. Animações de entrada ---------- */
  const observadorRevelar = new IntersectionObserver((entradas) => {
    entradas.forEach((entrada) => {
      if (entrada.isIntersecting) {
        entrada.target.classList.add('visivel');
        observadorRevelar.unobserve(entrada.target);
      }
    });
  }, { threshold: 0.12 });

  function observarRevelar(base = document) {
    $$('.revelar:not(.visivel)', base).forEach((elemento) => observadorRevelar.observe(elemento));
  }

  /* ---------- 5. Status "aberto/fechado" ---------- */
  const nomesDias = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];
  const { abre, fecha } = CLINITRAN.contato;

  // Descreve quando a clínica abre de novo
  function proximaAbertura(agora) {
    const hora = agora.getHours() + agora.getMinutes() / 60;
    if (diaUtil(agora.getDay()) && hora < abre) return `abrimos hoje às ${abre}h`;

    for (let i = 1; i <= 7; i++) {
      const dia = (agora.getDay() + i) % 7;
      if (diaUtil(dia)) return i === 1 ? `abrimos amanhã às ${abre}h` : `abrimos ${nomesDias[dia]} às ${abre}h`;
    }
    return '';
  }

  function atualizarStatus() {
    const agora = new Date();
    const hora = agora.getHours() + agora.getMinutes() / 60;
    const aberto = diaUtil(agora.getDay()) && hora >= abre && hora < fecha;
    const texto = aberto ? `Aberto agora · atendemos até as ${fecha}h` : `Fechado agora · ${proximaAbertura(agora)}`;

    // Todos os indicadores da página (atributo data-status)
    $$('[data-status]').forEach((status) => {
      status.classList.toggle('aberto', aberto);
      status.classList.toggle('fechado', !aberto);
      $('.status-texto', status).textContent = texto;
    });

    // Destaca a linha de horário do dia atual (página de contato)
    $$('#listaHorarios li').forEach((linha) => {
      const dias = linha.dataset.dias.split(',').map(Number);
      linha.classList.toggle('hoje', dias.includes(agora.getDay()));
    });
  }

  /* ---------- 6. Card de serviço ---------- */
  // Com "destino", o botão vira um link para outra página;
  // sem ele, é um botão que abre o modal na própria página.
  function criarCardServico(servico, destino = null) {
    const coluna = criar('div', 'col-12 col-md-6 col-lg-4');
    const card = criar('article', 'card card-servico h-100');
    const corpo = criar('div', 'card-body d-flex flex-column');

    const caixaIcone = criar('span', 'card-icone');
    caixaIcone.append(icone(servico.icone));

    const acao = criar(destino ? 'a' : 'button', 'btn btn-contorno mt-auto btn-detalhes', 'Saiba mais ');
    if (destino) {
      acao.href = destino;
    } else {
      acao.type = 'button';
      acao.dataset.id = servico.id;
    }
    acao.setAttribute('aria-label', `Saiba mais sobre ${servico.titulo}`);
    acao.append(icone('bi-arrow-right'));

    corpo.append(
      caixaIcone,
      criar('span', 'etiqueta', CLINITRAN.nomesCategorias[servico.categoria]),
      criar('h3', 'card-title', servico.titulo),
      criar('p', 'card-text', servico.resumo),
      acao
    );
    card.append(corpo);
    coluna.append(card);
    return coluna;
  }

  // Efeito "holofote": a luz do card acompanha o ponteiro do mouse
  function ativarHolofote(lista) {
    lista.addEventListener('pointermove', (evento) => {
      const card = evento.target.closest('.card-servico');
      if (!card) return;
      const area = card.getBoundingClientRect();
      card.style.setProperty('--x', `${evento.clientX - area.left}px`);
      card.style.setProperty('--y', `${evento.clientY - area.top}px`);
    });
  }

  /* ---------- 7. Inicialização ---------- */
  $('#anoAtual').textContent = new Date().getFullYear();
  atualizarBotaoTema();
  atualizarStatus();
  setInterval(atualizarStatus, 60000);
  observarRevelar();
  aoRolar();

  // Funções disponíveis para os scripts de cada página
  window.Clinitran = Object.freeze({
    $, $$, criar, icone, normalizar, limparTexto, formatarData, hojeISO, diaUtil,
    linkContato, avisar, movimentoReduzido, observarRevelar, criarCardServico, ativarHolofote
  });
})();
