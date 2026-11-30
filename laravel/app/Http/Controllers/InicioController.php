<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Página inicial do site.
 *
 * Os conteúdos repetitivos (slides, faixa e atalhos) ficam aqui como arrays.
 * Quando o CMS existir, basta trocar estes arrays por consultas ao banco:
 * a view não precisa mudar.
 */
class InicioController extends Controller
{
    public function __invoke(): View
    {
        return view('paginas.inicio', [
            'paginaAtiva' => 'inicio',

            'chips' => [
                ['icone' => 'bi-eye', 'texto' => 'Exame de visão completo'],
                ['icone' => 'bi-person-vcard', 'texto' => 'Categorias A, B, C, D e E'],
                ['icone' => 'bi-shield-check', 'texto' => 'Orientação com CNH vencida'],
            ],

            'slides' => [
                [
                    'imagem' => 'imagens/slide-1.svg',
                    'alt' => 'Ilustração de um volante laranja com um olho no centro, símbolo da Clinitran',
                    'rotulo' => 'o símbolo da Clinitran',
                    'titulo' => 'A visão em primeiro lugar',
                    'texto' => 'Enxergar bem é o primeiro passo para dirigir bem.',
                ],
                [
                    'imagem' => 'imagens/slide-2.svg',
                    'alt' => 'Ilustração de uma tabela de exame de vista ao lado de uma carteira de motorista',
                    'rotulo' => 'exame de vista',
                    'titulo' => 'Todas as categorias',
                    'texto' => 'De moto a carreta: A, B, C, D e E em um só lugar.',
                ],
                [
                    'imagem' => 'imagens/slide-3.svg',
                    'alt' => 'Ilustração de uma estrada com placas de trânsito ao entardecer',
                    'rotulo' => 'segurança no trânsito',
                    'titulo' => 'Trânsito mais seguro',
                    'texto' => 'Avaliação com ética, atenção e agilidade.',
                ],
            ],

            'faixa' => [
                'Renovação da CNH',
                'Primeira habilitação',
                'Adição de categoria',
                'Mudança de categoria',
                'Exame médico',
                'Exame psicotécnico',
            ],

            'atalhos' => [
                [
                    'url' => url('paginas/simulador.html'),
                    'icone' => 'bi-signpost-split',
                    'titulo' => 'Simulador',
                    'texto' => 'Descubra quais exames você precisa fazer e a validade da sua nova CNH.',
                    'acao' => 'Fazer a simulação',
                ],
                [
                    'url' => url('paginas/sobre.html'),
                    'icone' => 'bi-building',
                    'titulo' => 'Sobre nós',
                    'texto' => 'Conheça a clínica, a nossa história, missão, visão e valores.',
                    'acao' => 'Conhecer a clínica',
                ],
                [
                    'url' => url('paginas/duvidas.html'),
                    'icone' => 'bi-question-circle',
                    'titulo' => 'Dúvidas frequentes',
                    'texto' => 'O que levar, CNH vencida, tempo de atendimento e exame toxicológico.',
                    'acao' => 'Ver as dúvidas',
                ],
            ],
        ]);
    }
}
