<?php

namespace App\Http\Controllers;

use App\Conteudo\Markdown;
use App\Models\Contato;
use App\Models\Texto;
use Illuminate\View\View;

/**
 * Página "Sobre nós". Tudo editável no painel, em Textos do site › Sobre nós.
 * Os números são animados pelo js/sobre.js a partir de data-alvo.
 */
class SobrePaginaController extends Controller
{
    public function __invoke(): View
    {
        $t = Texto::daPagina('sobre');
        $contato = Contato::atual();

        return view('paginas.sobre', [
            'paginaAtiva' => 'sobre',
            'classeBody' => 'pagina-interna',
            't' => $t,
            'historiaHtml' => Markdown::paraHtml($t['historia.texto'], $contato),
            'numeros' => [
                ['valor' => (int) $t['numero_1.valor'], 'legenda' => $t['numero_1.legenda'], 'nome' => $t['numero_1.nome']],
                ['valor' => (int) $t['numero_2.valor'], 'legenda' => $t['numero_2.legenda'], 'nome' => $t['numero_2.nome']],
                // Horas por dia: calculado do horário, para não ficar desatualizado.
                ['valor' => max(0, $contato->fecha - $contato->abre), 'legenda' => $t['numero_3.legenda'], 'nome' => $t['numero_3.nome']],
            ],
            'valores' => Texto::itens($t['lista_valores.itens']),
        ]);
    }
}
