<?php

namespace App\Http\Controllers;

use App\Conteudo\Markdown;
use App\Models\Contato;
use App\Models\Texto;
use Illuminate\View\View;

/**
 * Política de privacidade (antes era um modal do Bootstrap, que exigia
 * JavaScript). Texto em Textos do site › Todas as páginas.
 */
class PrivacidadePaginaController extends Controller
{
    public function __invoke(): View
    {
        $tg = Texto::daPagina('global');

        return view('paginas.privacidade', [
            'classeBody' => 'pagina-interna',
            'privacidadeHtml' => Markdown::paraHtml($tg['privacidade.texto'], Contato::atual()),
        ]);
    }
}
