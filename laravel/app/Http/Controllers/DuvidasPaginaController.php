<?php

namespace App\Http\Controllers;

use App\Conteudo\Markdown;
use App\Models\Contato;
use App\Models\Duvida;
use App\Models\Texto;
use Illuminate\View\View;

/**
 * Página de dúvidas frequentes. O acordeão é montado aqui no servidor, a
 * partir das perguntas cadastradas no painel.
 */
class DuvidasPaginaController extends Controller
{
    public function __invoke(): View
    {
        $t = Texto::daPagina('duvidas');
        $contato = Contato::atual();

        $duvidas = array_map(fn (array $d) => [
            'pergunta' => $d['pergunta'],
            'resposta' => Markdown::paraHtml($d['resposta'], $contato),
        ], Duvida::paraPagina());

        return view('paginas.duvidas', [
            'paginaAtiva' => 'duvidas',
            'classeBody' => 'pagina-interna',
            't' => $t,
            'duvidas' => $duvidas,
            'textoLateral' => Markdown::emLinha($t['lateral.texto'], $contato),
        ]);
    }
}
