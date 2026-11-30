<?php

namespace App\Conteudo;

/**
 * Textos originais do site, por página.
 *
 * É a única fonte das chaves editáveis: o TextoSeeder cria as linhas no
 * banco a partir daqui, o painel usa para "restaurar o original" e a página
 * usa como reserva se alguma linha não existir no banco.
 *
 * Tipos: linha (uma linha), paragrafo (texto corrido), lista (um item por linha)
 * e markdown (texto com títulos e negrito; ver App\Conteudo\Markdown).
 */
final class TextosPadrao
{
    public const PAGINAS = [
        'inicio' => [
            // Google e redes sociais
            'seo.titulo' => ['Google e redes sociais', 'Título da aba e do resultado no Google', 'linha',
                'Clinitran Exames | Exames médicos e psicotécnicos para CNH em Colatina (ES)'],
            'seo.descricao' => ['Google e redes sociais', 'Descrição no Google', 'paragrafo',
                'Clinitran Exames: clínica de trânsito em Colatina (ES). Exames médicos e psicotécnicos para renovação, primeira habilitação, adição e mudança de categoria da CNH, de A a E.'],

            // Topo da página (sobre o vídeo)
            'hero.titulo' => ['Topo da página', 'Título', 'linha', 'Bem-vindo à Clinitran.'],
            'hero.destaque' => ['Topo da página', 'Título (parte colorida)', 'linha', 'Sua CNH começa com um bom exame.'],
            'hero.texto' => ['Topo da página', 'Texto de apresentação', 'paragrafo',
                'Clínica de trânsito em Colatina (ES) com exames médicos e psicotécnicos para renovação, primeira habilitação, adição e mudança de categoria, de A a E.'],
            'hero.botao_agendar' => ['Topo da página', 'Botão principal', 'linha', 'Agendar exame'],
            'hero.botao_simulador' => ['Topo da página', 'Botão secundário', 'linha', 'Qual exame eu preciso?'],
            'hero.chip_1' => ['Topo da página', 'Selo 1 (ícone de olho)', 'linha', 'Exame de visão completo'],
            'hero.chip_2' => ['Topo da página', 'Selo 2 (ícone de carteira)', 'linha', 'Categorias A, B, C, D e E'],
            'hero.chip_3' => ['Topo da página', 'Selo 3 (ícone de escudo)', 'linha', 'Orientação com CNH vencida'],

            // Carrossel: títulos e textos ficam na tabela slides (painel > Carrossel).

            // Faixa animada
            'faixa.itens' => ['Faixa animada', 'Itens da faixa', 'lista',
                "Renovação da CNH\nPrimeira habilitação\nAdição de categoria\nMudança de categoria\nExame médico\nExame psicotécnico"],

            // Serviços em destaque
            'destaques.subtitulo' => ['Serviços em destaque', 'Chamada pequena', 'linha', 'Em destaque'],
            'destaques.titulo' => ['Serviços em destaque', 'Título', 'linha', 'Nossos principais serviços'],
            'destaques.texto' => ['Serviços em destaque', 'Texto', 'paragrafo', 'Os exames mais procurados pelos motoristas de Colatina e região.'],
            'destaques.botao' => ['Serviços em destaque', 'Botão', 'linha', 'Ver todos os serviços'],

            // Atalhos
            'atalhos.subtitulo' => ['Atalhos', 'Chamada pequena', 'linha', 'Por onde começar'],
            'atalhos.titulo' => ['Atalhos', 'Título', 'linha', 'Tudo o que você precisa para a sua CNH'],
            'atalho_1.titulo' => ['Atalhos', 'Simulador: título', 'linha', 'Simulador'],
            'atalho_1.texto' => ['Atalhos', 'Simulador: texto', 'paragrafo', 'Descubra quais exames você precisa fazer e a validade da sua nova CNH.'],
            'atalho_1.acao' => ['Atalhos', 'Simulador: link', 'linha', 'Fazer a simulação'],
            'atalho_2.titulo' => ['Atalhos', 'Sobre nós: título', 'linha', 'Sobre nós'],
            'atalho_2.texto' => ['Atalhos', 'Sobre nós: texto', 'paragrafo', 'Conheça a clínica, a nossa história, missão, visão e valores.'],
            'atalho_2.acao' => ['Atalhos', 'Sobre nós: link', 'linha', 'Conhecer a clínica'],
            'atalho_3.titulo' => ['Atalhos', 'Dúvidas: título', 'linha', 'Dúvidas frequentes'],
            'atalho_3.texto' => ['Atalhos', 'Dúvidas: texto', 'paragrafo', 'O que levar, CNH vencida, tempo de atendimento e exame toxicológico.'],
            'atalho_3.acao' => ['Atalhos', 'Dúvidas: link', 'linha', 'Ver as dúvidas'],

            // Chamada final
            'chamada.titulo' => ['Chamada para agendar', 'Título', 'linha', 'Pronto para agendar o seu exame?'],
            'chamada.texto' => ['Chamada para agendar', 'Texto ({horario} = horário de Dados de contato)', 'paragrafo', 'Atendemos de segunda a sexta, das {horario}, na Vila Nova, em Colatina (ES).'],
            'chamada.botao' => ['Chamada para agendar', 'Botão', 'linha', 'Agendar exame'],
        ],

        'servicos' => [
            'seo.titulo' => ['Google e redes sociais', 'Título da aba e do resultado no Google', 'linha', 'Serviços | Clinitran Exames'],
            'seo.descricao' => ['Google e redes sociais', 'Descrição no Google', 'paragrafo',
                'Clinitran Exames: clínica de trânsito em Colatina (ES). Exame médico, exame psicotécnico, renovação, primeira habilitação, adição e mudança de categoria.'],

            'cabecalho.subtitulo' => ['Cabeçalho', 'Chamada pequena', 'linha', 'O que fazemos'],
            'cabecalho.titulo' => ['Cabeçalho', 'Título', 'linha', 'Nossos serviços'],
            'cabecalho.texto' => ['Cabeçalho', 'Texto (use **texto** para negrito)', 'paragrafo',
                'Exames médicos e psicotécnicos para todas as etapas da sua CNH. Filtre por categoria ou pesquise, e toque em **Saiba mais** para ver os detalhes.'],

            'modal.inclui' => ['Detalhes do serviço', 'Título da lista de itens', 'linha', 'O que inclui:'],
            'modal.publico' => ['Detalhes do serviço', 'Rótulo do público', 'linha', 'Para quem:'],
            'modal.botao' => ['Detalhes do serviço', 'Botão de agendar', 'linha', 'Quero agendar'],

            'chamada.titulo' => ['Chamada para o simulador', 'Título', 'linha', 'Não sabe qual exame fazer?'],
            'chamada.texto' => ['Chamada para o simulador', 'Texto', 'paragrafo', 'Responda três perguntas no simulador e veja o seu roteiro completo.'],
            'chamada.botao' => ['Chamada para o simulador', 'Botão', 'linha', 'Usar o simulador'],
        ],

        'simulador' => [
            'seo.titulo' => ['Google e redes sociais', 'Título da aba e do resultado no Google', 'linha', 'Simulador: qual exame eu preciso? | Clinitran Exames'],
            'seo.descricao' => ['Google e redes sociais', 'Descrição no Google', 'paragrafo',
                'Clinitran Exames: clínica de trânsito em Colatina (ES). Descubra quais exames você precisa fazer e a validade estimada da sua nova CNH.'],

            'cabecalho.subtitulo' => ['Cabeçalho', 'Chamada pequena', 'linha', 'Simulador'],
            'cabecalho.titulo' => ['Cabeçalho', 'Título', 'linha', 'Qual exame eu preciso?'],
            'cabecalho.texto' => ['Cabeçalho', 'Texto', 'paragrafo',
                'Responda três perguntas e veja o seu roteiro: exames, documentos e a validade estimada da nova CNH.'],

            'pergunta_1' => ['Perguntas', 'Pergunta 1', 'linha', 'Qual é a sua situação?'],
            'pergunta_2' => ['Perguntas', 'Pergunta 2', 'linha', 'Qual categoria?'],
            'pergunta_3' => ['Perguntas', 'Pergunta 3', 'linha', 'Sobre você'],
            'campo.nascimento' => ['Perguntas', 'Campo de data de nascimento', 'linha', 'Data de nascimento'],
            'campo.remunerada' => ['Perguntas', 'Opção de atividade remunerada', 'linha', 'Trabalho como motorista (atividade remunerada)'],

            'resultado.titulo' => ['Resultado', 'Título', 'linha', 'Seu roteiro'],
            'resultado.botao' => ['Resultado', 'Botão de agendar', 'linha', 'Agendar com este roteiro'],
            'resultado.aviso' => ['Resultado', 'Aviso legal', 'paragrafo',
                'Simulação informativa. As exigências podem mudar: confirme sempre no atendimento ou no site do Detran-ES.'],
        ],

        'sobre' => [
            'seo.titulo' => ['Google e redes sociais', 'Título da aba e do resultado no Google', 'linha', 'Sobre nós | Clinitran Exames'],
            'seo.descricao' => ['Google e redes sociais', 'Descrição no Google', 'paragrafo',
                'Clinitran Exames: clínica de trânsito em Colatina (ES). Conheça a nossa história, missão, visão e valores.'],

            'cabecalho.subtitulo' => ['Cabeçalho', 'Chamada pequena', 'linha', 'Sobre nós'],
            'cabecalho.titulo' => ['Cabeçalho', 'Título', 'linha', 'Conheça a Clinitran'],
            'cabecalho.texto' => ['Cabeçalho', 'Texto', 'paragrafo',
                'Uma clínica de trânsito nova em Colatina (ES), feita para tornar os exames da CNH rápidos, claros e acolhedores.'],

            'historia.imagem' => ['Nossa história', 'Imagem da clínica', 'imagem', 'imagens/clinica.svg'],
            'historia.imagem_alt' => ['Nossa história', 'Descrição da imagem (para leitores de tela)', 'paragrafo',
                'Ilustração da fachada da Clinitran Exames: parede laranja com a placa da clínica, janela e porta com grade'],
            'historia.selo_destaque' => ['Nossa história', 'Selo sobre a imagem: parte em negrito', 'linha', 'Vila Nova'],
            'historia.selo_texto' => ['Nossa história', 'Selo sobre a imagem: resto', 'linha', 'Colatina (ES)'],
            'historia.subtitulo' => ['Nossa história', 'Chamada pequena', 'linha', 'Nossa história'],
            'historia.titulo' => ['Nossa história', 'Título', 'linha', 'Uma clínica nova, feita para o motorista'],
            'historia.texto' => ['Nossa história', 'Texto', 'markdown', <<<'MD'
                A **Clinitran Exames** nasceu no bairro Vila Nova, em Colatina (ES), com um objetivo simples: tornar os exames da CNH rápidos, claros e acolhedores. Somos uma clínica de trânsito especializada em **exames médicos e psicotécnicos**.

                Atendemos renovação, primeira habilitação, adição e mudança de categoria, de motociclistas a motoristas profissionais de caminhão, ônibus e carreta. E orientamos você em todo o processo, inclusive quando a carteira já está vencida.

                A visão é o sentido mais usado ao volante. Por isso o nosso símbolo é um **volante com um olho no centro**.
                MD],

            'numero_1.valor' => ['Números', 'Número 1: valor', 'numero', '5'],
            'numero_1.legenda' => ['Números', 'Número 1: legenda', 'linha', 'categorias atendidas (A a E)'],
            'numero_1.nome' => ['Números', 'Número 1: nome (para leitores de tela)', 'linha', 'Categorias atendidas'],
            'numero_2.valor' => ['Números', 'Número 2: valor', 'numero', '2'],
            'numero_2.legenda' => ['Números', 'Número 2: legenda', 'linha', 'tipos de exame: médico e psicotécnico'],
            'numero_2.nome' => ['Números', 'Número 2: nome (para leitores de tela)', 'linha', 'Tipos de exame'],
            'numero_3.legenda' => ['Números', 'Número 3: legenda (o valor é calculado pelo horário de Dados de contato)', 'linha', 'horas de atendimento por dia'],
            'numero_3.nome' => ['Números', 'Número 3: nome (para leitores de tela)', 'linha', 'Horas de atendimento'],

            'valores.subtitulo' => ['Missão, visão e valores', 'Chamada pequena', 'linha', 'No que acreditamos'],
            'valores.titulo' => ['Missão, visão e valores', 'Título', 'linha', 'Missão, visão e valores'],
            'missao.titulo' => ['Missão, visão e valores', 'Card 1: título', 'linha', 'Missão'],
            'missao.texto' => ['Missão, visão e valores', 'Card 1: texto', 'paragrafo',
                'Contribuir para um trânsito mais seguro, avaliando a saúde e a visão dos motoristas com ética, atenção e agilidade.'],
            'visao.titulo' => ['Missão, visão e valores', 'Card 2: título', 'linha', 'Visão'],
            'visao.texto' => ['Missão, visão e valores', 'Card 2: texto', 'paragrafo',
                'Ser a clínica de trânsito de confiança dos motoristas de Colatina, do interior e de toda a região.'],
            'lista_valores.titulo' => ['Missão, visão e valores', 'Card 3: título', 'linha', 'Valores'],
            'lista_valores.itens' => ['Missão, visão e valores', 'Card 3: itens', 'lista',
                "Segurança no trânsito\nRespeito ao motorista\nÉtica e transparência\nOrientação em todo o processo"],
        ],

        'duvidas' => [
            'seo.titulo' => ['Google e redes sociais', 'Título da aba e do resultado no Google', 'linha', 'Dúvidas frequentes | Clinitran Exames'],
            'seo.descricao' => ['Google e redes sociais', 'Descrição no Google', 'paragrafo',
                'Clinitran Exames: clínica de trânsito em Colatina (ES). Respostas sobre documentos, CNH vencida, psicotécnico, validade e exame toxicológico.'],

            'cabecalho.subtitulo' => ['Cabeçalho', 'Chamada pequena', 'linha', 'Dúvidas'],
            'cabecalho.titulo' => ['Cabeçalho', 'Título', 'linha', 'Perguntas frequentes'],
            'cabecalho.texto' => ['Cabeçalho', 'Texto', 'paragrafo', 'As respostas para as dúvidas mais comuns sobre os exames e a sua CNH.'],

            'lateral.titulo' => ['Quadro "Ainda com dúvidas?"', 'Título', 'linha', 'Ainda com dúvidas?'],
            'lateral.texto' => ['Quadro "Ainda com dúvidas?"', 'Texto ({horario} = horário de Dados de contato)', 'paragrafo',
                'Fale com a nossa equipe. Respondemos pelo WhatsApp de segunda a sexta, das {horario}.'],
            'lateral.botao_whatsapp' => ['Quadro "Ainda com dúvidas?"', 'Botão do WhatsApp', 'linha', 'Chamar no WhatsApp'],
            'lateral.botao_mensagem' => ['Quadro "Ainda com dúvidas?"', 'Botão da página de contato', 'linha', 'Enviar mensagem'],
        ],

        'contato' => [
            'seo.titulo' => ['Google e redes sociais', 'Título da aba e do resultado no Google', 'linha', 'Contato e agendamento | Clinitran Exames'],
            'seo.descricao' => ['Google e redes sociais', 'Descrição no Google', 'paragrafo',
                'Clinitran Exames: clínica de trânsito em Colatina (ES). Endereço, telefone, WhatsApp, horários e formulário para agendar o seu exame.'],

            'cabecalho.subtitulo' => ['Cabeçalho', 'Chamada pequena', 'linha', 'Fale conosco'],
            'cabecalho.titulo' => ['Cabeçalho', 'Título', 'linha', 'Contato e agendamento'],
            'cabecalho.texto' => ['Cabeçalho', 'Texto', 'paragrafo', 'Preencha o formulário e envie pelo WhatsApp ou e-mail, com a mensagem já pronta.'],

            'horarios.titulo' => ['Informações de contato', 'Título dos horários', 'linha', 'Horário de atendimento'],
            'horarios.dias_uteis' => ['Informações de contato', 'Dias de atendimento', 'linha', 'Segunda a sexta'],
            'horarios.fechado' => ['Informações de contato', 'Dias sem atendimento', 'linha', 'Sábado, domingo e feriados'],
            'mapa.texto' => ['Informações de contato', 'Aviso do mapa', 'paragrafo', 'O mapa é fornecido pelo Google e só é carregado com a sua permissão.'],
            'mapa.botao' => ['Informações de contato', 'Botão do mapa', 'linha', 'Mostrar mapa'],

            'formulario.botao' => ['Formulário', 'Botão de enviar', 'linha', 'Preparar mensagem'],
        ],

        // Partes que aparecem em todas as páginas.
        'global' => [
            'marca.nome' => ['Menu', 'Nome da marca', 'linha', 'CliniTran'],
            'marca.slogan' => ['Menu', 'Frase abaixo do nome', 'linha', 'Exames para CNH'],
            'menu.botao' => ['Menu', 'Botão de agendar (computador)', 'linha', 'Agendar'],
            'menu.botao_celular' => ['Menu', 'Botão de agendar (celular)', 'linha', 'Agendar exame'],

            'rodape.descricao' => ['Rodapé', 'Texto sobre a clínica', 'paragrafo',
                'Exames médicos e psicotécnicos para CNH: renovação, primeira habilitação, adição e mudança de categoria. Colatina, interior e região (ES).'],
            'rodape.copyright' => ['Rodapé', 'Direitos autorais (depois do ano)', 'linha', 'Clinitran Exames. Todos os direitos reservados.'],

            'privacidade.titulo' => ['Política de privacidade', 'Título da página (também é o link no rodapé)', 'linha', 'Política de Privacidade'],
            'privacidade.texto' => ['Política de privacidade', 'Texto', 'markdown', <<<'MD'
                Respeitamos a sua privacidade e seguimos a Lei Geral de Proteção de Dados (LGPD, Lei nº 13.709/2018).

                ### Quais dados coletamos

                Somente os dados que você digita no formulário: nome, e-mail, telefone, assunto, data de preferência e mensagem.

                ### Como os dados são enviados

                Este site **não grava** os seus dados. Ao enviar o formulário, eles passam pelo nosso servidor só para conferir os campos e montar a mensagem; depois ela é aberta no seu WhatsApp ou no seu aplicativo de e-mail, e **você decide** se quer enviá-la à clínica.

                ### Para que usamos

                Apenas para responder ao seu contato e agendar o seu exame. Não vendemos nem compartilhamos os seus dados.

                ### Armazenamento no navegador

                O site usa cookies apenas para lembrar as suas escolhas de tema (claro ou escuro) e de animação, e um cookie técnico de sessão, necessário para o funcionamento das páginas. Não usamos cookies de rastreamento.

                ### Conteúdo de terceiros

                O mapa é fornecido pelo Google Maps e só é carregado quando você clica em *Mostrar mapa*, na página de contato.

                ### Seus direitos

                Você pode pedir a qualquer momento a consulta, a correção ou a exclusão dos seus dados pelo e-mail {email}.
                MD],
        ],
    ];

    /** Ordem das páginas no painel. */
    public const NOMES_PAGINAS = [
        'inicio' => 'Página inicial',
        'servicos' => 'Serviços',
        'simulador' => 'Simulador',
        'sobre' => 'Sobre nós',
        'duvidas' => 'Dúvidas',
        'contato' => 'Contato',
        'global' => 'Todas as páginas',
    ];

    /**
     * Definições de uma página, já com nomes de campo.
     *
     * @return array<string, array{secao: string, rotulo: string, tipo: string, valor: string, ordem: int}>
     */
    public static function da(string $pagina): array
    {
        $definicoes = [];
        $ordem = 0;

        foreach (self::PAGINAS[$pagina] ?? [] as $chave => [$secao, $rotulo, $tipo, $valor]) {
            $definicoes[$chave] = compact('secao', 'rotulo', 'tipo', 'valor', 'ordem');
            $ordem++;
        }

        return $definicoes;
    }

    public static function valor(string $pagina, string $chave): ?string
    {
        return self::PAGINAS[$pagina][$chave][3] ?? null;
    }
}
