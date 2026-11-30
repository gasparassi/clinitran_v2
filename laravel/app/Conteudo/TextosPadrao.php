<?php

namespace App\Conteudo;

/**
 * Textos originais do site, por página.
 *
 * É a única fonte das chaves editáveis: o TextoSeeder cria as linhas no
 * banco a partir daqui, o painel usa para "restaurar o original" e a página
 * usa como reserva se alguma linha não existir no banco.
 *
 * Tipos: linha (uma linha), paragrafo (texto corrido), lista (um item por linha).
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

            // Carrossel
            'slide_1.titulo' => ['Carrossel', 'Slide 1: título', 'linha', 'A visão em primeiro lugar'],
            'slide_1.texto' => ['Carrossel', 'Slide 1: texto', 'linha', 'Enxergar bem é o primeiro passo para dirigir bem.'],
            'slide_2.titulo' => ['Carrossel', 'Slide 2: título', 'linha', 'Todas as categorias'],
            'slide_2.texto' => ['Carrossel', 'Slide 2: texto', 'linha', 'De moto a carreta: A, B, C, D e E em um só lugar.'],
            'slide_3.titulo' => ['Carrossel', 'Slide 3: título', 'linha', 'Trânsito mais seguro'],
            'slide_3.texto' => ['Carrossel', 'Slide 3: texto', 'linha', 'Avaliação com ética, atenção e agilidade.'],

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
            'chamada.texto' => ['Chamada para agendar', 'Texto', 'paragrafo', 'Atendemos de segunda a sexta, das 8h às 17h, na Vila Nova, em Colatina (ES).'],
            'chamada.botao' => ['Chamada para agendar', 'Botão', 'linha', 'Agendar exame'],
        ],
    ];

    public const NOMES_PAGINAS = [
        'inicio' => 'Página inicial',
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
