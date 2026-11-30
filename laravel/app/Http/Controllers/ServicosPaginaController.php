<?php

namespace App\Http\Controllers;

use App\Conteudo\Markdown;
use App\Models\Servico;
use App\Models\Texto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Página de serviços e página de cada serviço, montadas no servidor.
 *
 * O filtro por categoria e a busca são um formulário GET comum
 * (/servicos?categoria=exames&busca=visão); antes eram feitos pelo
 * servicos.js. O antigo modal de detalhes virou /servicos/{id}.
 */
class ServicosPaginaController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        // Links antigos (servicos?servico=2) abriam o modal do serviço.
        if ($request->filled('servico')) {
            return redirect()->route('servicos.detalhe', (int) $request->query('servico'), 301);
        }

        $t = Texto::daPagina('servicos');

        $categoria = $request->query('categoria');
        $categoria = array_key_exists((string) $categoria, Servico::CATEGORIAS) ? $categoria : null;
        $busca = mb_substr(trim((string) $request->query('busca', '')), 0, 40);

        return view('paginas.servicos', [
            'paginaAtiva' => 'servicos',
            'classeBody' => 'pagina-interna',
            't' => $t,
            'textoCabecalho' => Markdown::emLinha($t['cabecalho.texto']),
            'categorias' => Servico::CATEGORIAS,
            'categoriaAtual' => $categoria,
            'busca' => $busca,
            'servicos' => Servico::filtrar(Servico::doSite(), $categoria, $busca),
        ]);
    }

    public function show(int $id): View
    {
        $servico = Servico::doSite()->firstWhere('id', $id) ?? abort(404);

        return view('paginas.servico', [
            'paginaAtiva' => 'servicos',
            'classeBody' => 'pagina-interna',
            't' => Texto::daPagina('servicos'),
            'servico' => $servico,
        ]);
    }
}
