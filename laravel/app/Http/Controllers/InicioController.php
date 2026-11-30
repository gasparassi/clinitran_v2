<?php

namespace App\Http\Controllers;

use App\Conteudo\Markdown;
use App\Models\Contato;
use App\Models\Servico;
use App\Models\Slide;
use App\Models\Texto;
use Illuminate\View\View;

/**
 * Página inicial do site.
 *
 * Textos e slides vêm do banco (editáveis no painel, em "Textos do site"
 * e "Carrossel"). Ícones e links continuam aqui no código.
 */
class InicioController extends Controller
{
    public function __invoke(): View
    {
        $t = Texto::daPagina('inicio');

        return view('paginas.inicio', [
            'paginaAtiva' => 'inicio',
            't' => $t,
            // Aceita **negrito** e o marcador {horario}.
            'chamadaTexto' => Markdown::emLinha($t['chamada.texto'], Contato::atual()),

            'chips' => [
                ['icone' => 'bi-eye', 'texto' => $t['hero.chip_1']],
                ['icone' => 'bi-person-vcard', 'texto' => $t['hero.chip_2']],
                ['icone' => 'bi-shield-check', 'texto' => $t['hero.chip_3']],
            ],

            'slides' => Slide::paraCarrossel(),

            'destaques' => Servico::doSite()->where('destaque', true)->values(),

            'faixa' => Texto::itens($t['faixa.itens']),

            'atalhos' => [
                [
                    'url' => route('simulador'),
                    'icone' => 'bi-signpost-split',
                    'titulo' => $t['atalho_1.titulo'],
                    'texto' => $t['atalho_1.texto'],
                    'acao' => $t['atalho_1.acao'],
                ],
                [
                    'url' => route('sobre'),
                    'icone' => 'bi-building',
                    'titulo' => $t['atalho_2.titulo'],
                    'texto' => $t['atalho_2.texto'],
                    'acao' => $t['atalho_2.acao'],
                ],
                [
                    'url' => route('duvidas'),
                    'icone' => 'bi-question-circle',
                    'titulo' => $t['atalho_3.titulo'],
                    'texto' => $t['atalho_3.texto'],
                    'acao' => $t['atalho_3.acao'],
                ],
            ],
        ]);
    }
}
