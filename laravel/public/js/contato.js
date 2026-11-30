/* ==========================================================
   Clinitran Exames - contato.js (página de contato)
   1. Copiar endereço e mapa sob demanda
   2. Validação do formulário, máscara e contador
   3. Envio pelo WhatsApp ou e-mail
   4. Preenchimento vindo de outras páginas (serviços/simulador)
   ========================================================== */
(function () {
  'use strict';

  const { $, criar, icone, limparTexto, formatarData, hojeISO, diaUtil, avisar, movimentoReduzido } = window.Clinitran;
  const { contato } = CLINITRAN;

  /* ---------- 1. Endereço e mapa ---------- */
  $('#btnCopiarEndereco').addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(contato.endereco);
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
    mapa.src = 'https://www.google.com/maps?q=' + encodeURIComponent(contato.endereco) + '&output=embed';
    mapa.loading = 'lazy';
    mapa.referrerPolicy = 'strict-origin-when-cross-origin';
    mapa.setAttribute('sandbox', 'allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox');
    area.classList.add('carregado');
    area.replaceChildren(mapa);
  });

  /* ---------- 2. Formulário ---------- */
  const form = $('#formContato');
  const alerta = $('#alertaFormulario');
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

  /* ---------- 3. Envio ---------- */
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
      return `mailto:${contato.email}?subject=${encodeURIComponent(assunto)}&body=${encodeURIComponent(texto)}`;
    }
    return `https://wa.me/${contato.whatsapp}?text=${encodeURIComponent(texto)}`;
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

  /* ---------- 4. Preenchimento vindo de outras páginas ---------- */
  // Ex.: contato.html?assunto=Renovação&mensagem=Olá!...
  // Os valores são tratados como texto e validados antes de entrar no formulário.
  function preencherPelaUrl() {
    const parametros = new URLSearchParams(window.location.search);
    const assunto = parametros.get('assunto');
    const mensagem = parametros.get('mensagem');
    if (!assunto && !mensagem) return;

    // O assunto só é aceito se for uma das opções da lista
    const opcoesValidas = Array.from(campos.assunto.options).map((opcao) => opcao.value).filter(Boolean);
    if (assunto && opcoesValidas.includes(assunto)) {
      campos.assunto.value = assunto;
      campos.assunto.dispatchEvent(new Event('change'));
    }

    if (mensagem) {
      campos.mensagem.value = limparTexto(mensagem, true).slice(0, 500);
      atualizarContador();
      validarCampo('mensagem');
    }

    // Limpa o endereço para os dados não ficarem visíveis na barra
    try {
      window.history.replaceState(null, '', window.location.pathname);
    } catch (erro) {
      // Alguns navegadores não permitem alterar o endereço de arquivos locais.
    }

    $('#formContato').scrollIntoView({ behavior: movimentoReduzido ? 'auto' : 'smooth', block: 'start' });
    campos.nome.focus({ preventScroll: true });
    avisar('Formulário preenchido. Complete seus dados.');
  }

  atualizarContador();
  preencherPelaUrl();
})();
