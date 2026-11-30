<?php

namespace App\Http\Controllers;

use App\Models\Texto;
use Illuminate\View\View;

/**
 * Página inicial do site.
 *
 * Os textos vêm do banco (editáveis no painel, em "Textos do site").
 * Ícones, links e imagens continuam aqui no código.
 */
class InicioController extends Controller
{
    public function __invoke(): View
    {
        $t = Texto::daPagina('inicio');

        return view('paginas.inicio', [
            'paginaAtiva' => 'inicio',
            't' => $t,

            'chips' => [
                ['icone' => 'bi-eye', 'texto' => $t['hero.chip_1']],
                ['icone' => 'bi-person-vcard', 'texto' => $t['hero.chip_2']],
                ['icone' => 'bi-shield-check', 'texto' => $t['hero.chip_3']],
            ],

            'slides' => [
                [
                    'imagem' => 'imagens/slide-1.svg',
                    'alt' => 'Ilustração de um volante laranja com um olho no centro, símbolo da Clinitran',
                    'rotulo' => 'o símbolo da Clinitran',
                    'titulo' => $t['slide_1.titulo'],
                    'texto' => $t['slide_1.texto'],
                ],
                [
                    'imagem' => 'imagens/slide-2.svg',
                    'alt' => 'Ilustração de uma tabela de exame de vista ao lado de uma carteira de motorista',
                    'rotulo' => 'exame de vista',
                    'titulo' => $t['slide_2.titulo'],
                    'texto' => $t['slide_2.texto'],
                ],
                [
                    'imagem' => 'imagens/slide-3.svg',
                    'alt' => 'Ilustração de uma estrada com placas de trânsito ao entardecer',
                    'rotulo' => 'segurança no trânsito',
                    'titulo' => $t['slide_3.titulo'],
                    'texto' => $t['slide_3.texto'],
                ],
            ],

            'faixa' => Texto::itens($t['faixa.itens']),

            'atalhos' => [
                [
                    'url' => url('paginas/simulador.html'),
                    'icone' => 'bi-signpost-split',
                    'titulo' => $t['atalho_1.titulo'],
                    'texto' => $t['atalho_1.texto'],
                    'acao' => $t['atalho_1.acao'],
                ],
                [
                    'url' => url('paginas/sobre.html'),
                    'icone' => 'bi-building',
                    'titulo' => $t['atalho_2.titulo'],
                    'texto' => $t['atalho_2.texto'],
                    'acao' => $t['atalho_2.acao'],
                ],
                [
                    'url' => url('paginas/duvidas.html'),
                    'icone' => 'bi-question-circle',
                    'titulo' => $t['atalho_3.titulo'],
                    'texto' => $t['atalho_3.texto'],
                    'acao' => $t['atalho_3.acao'],
                ],
            ],
        ]);
    }
}
