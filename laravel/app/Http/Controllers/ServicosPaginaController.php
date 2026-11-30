<?php

namespace App\Http\Controllers;

use App\Conteudo\Markdown;
use App\Models\Servico;
use App\Models\Texto;
use Illuminate\View\View;

/**
 * Página de serviços.
 *
 * Os cards, o filtro, a busca e o modal são montados pelo js/servicos.js a
 * partir de /js/dados-servicos.js (serviços cadastrados no painel).
 */
class ServicosPaginaController extends Controller
{
    public function __invoke(): View
    {
        $t = Texto::daPagina('servicos');

        return view('paginas.servicos', [
            'paginaAtiva' => 'servicos',
            'classeBody' => 'pagina-interna',
            't' => $t,
            'textoCabecalho' => Markdown::emLinha($t['cabecalho.texto']),
            'categorias' => Servico::CATEGORIAS,
        ]);
    }
}
