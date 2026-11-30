/* ==========================================================
   Clinitran Exames - simulador.js ("Qual exame eu preciso?")
   1. Regras por situação e categoria
   2. Idade e validade da CNH
   3. Montagem do roteiro
   4. Eventos e agendamento com o roteiro
   ========================================================== */
(function () {
  'use strict';

  const { $, $$, criar, icone, hojeISO, linkContato } = window.Clinitran;

  const formSimulador = $('#formSimulador');
  const resultadoSimulador = $('#resultadoSimulador');
  const campoNascimento = $('#simNascimento');
  const chaveRemunerada = $('#simRemunerada');
  const btnUsarSimulacao = $('#btnUsarSimulacao');

  /* ---------- 1. Regras ---------- */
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

  /* ---------- 2. Idade e validade ---------- */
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

  // Validade da CNH conforme a idade (Código de Trânsito Brasileiro, art. 147)
  function anosDeValidade(idade) {
    if (idade < 50) return 10;
    if (idade < 70) return 5;
    return 3;
  }

  // Retorna '' se a data estiver correta ou o texto do erro
  function erroNascimento(dataISO) {
    if (!dataISO) return '';
    const idade = calcularIdade(dataISO);
    if (Number.isNaN(idade)) return 'Data inválida.';
    if (dataISO > hojeISO()) return 'A data não pode estar no futuro.';
    if (idade > 110) return 'Confira o ano de nascimento.';
    if (idade < 18) return 'É preciso ter pelo menos 18 anos para dirigir.';
    return '';
  }

  /* ---------- 3. Roteiro ---------- */
  function criarEtapa(nomeIcone, titulo, detalhe, opcional = false) {
    const li = criar('li', opcional ? 'opcional' : '');
    const bolinha = criar('span', 'roteiro-icone');
    bolinha.append(icone(nomeIcone));
    const texto = criar('div');
    texto.append(criar('strong', '', titulo), criar('small', '', detalhe));
    li.append(bolinha, texto);
    return li;
  }

  function atualizarSimulador() {
    const dados = lerSimulador();
    const erro = erroNascimento(dados.nascimento);
    const profissional = ['C', 'D', 'E'].includes(dados.categoria);

    $('#dicaCategoria').textContent = dicasCategoria[dados.categoria];
    campoNascimento.classList.toggle('is-invalid', erro !== '');
    $('#erroNascimento').textContent = erro;

    const etapas = [criarEtapa('bi-eye', 'Exame médico',
      'Visão, pressão arterial, coordenação e reflexos. Leve seus óculos ou lentes, se usar.')];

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

    // Aviso de idade mínima para D e E
    if (!erro && dados.nascimento && ['D', 'E'].includes(dados.categoria) && calcularIdade(dados.nascimento) < 21) {
      blocos.push(criar('p', 'alert alert-warning mt-3 mb-0', 'Atenção: as categorias D e E exigem idade mínima de 21 anos.'));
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

    // O botão de agendar leva o roteiro para o formulário de contato
    const extra = dados.remunerada ? ', com atividade remunerada' : '';
    // (na versão Laravel, o endereço da página de contato vem do HTML)
    btnUsarSimulacao.href = linkContato(
      btnUsarSimulacao.dataset.destino || 'contato.html',
      assuntoPorSituacao[dados.situacao],
      `Olá! Fiz a simulação no site: ${nomesSituacao[dados.situacao]}, categoria ${dados.categoria}${extra}. Gostaria de agendar.`
    );
  }

  /* ---------- 4. Eventos ---------- */
  // Evento change: qualquer resposta alterada atualiza o roteiro
  formSimulador.addEventListener('change', (evento) => {
    if (evento.target.name === 'situacao') ajustarCategorias();
    atualizarSimulador();
  });

  formSimulador.addEventListener('submit', (evento) => evento.preventDefault());
  campoNascimento.max = hojeISO();

  ajustarCategorias();
  atualizarSimulador();
})();
