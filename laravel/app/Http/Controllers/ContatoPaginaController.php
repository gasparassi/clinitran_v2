<?php

namespace App\Http\Controllers;

use App\Models\Texto;
use Illuminate\View\View;

/**
 * Página de contato e agendamento.
 *
 * Os dados de contato ($contato) e os textos globais ($tg) chegam pela
 * view composer do AppServiceProvider; aqui ficam os textos da página e
 * as opções do formulário.
 */
class ContatoPaginaController extends Controller
{
    /**
     * Opções do campo "Assunto". Os valores são usados pelo JavaScript
     * (js/contato.js) e pelos links das páginas de serviços e do simulador
     * (?assunto=Renovação), por isso ficam no código.
     */
    public const ASSUNTOS = [
        'Renovação' => 'Renovação da CNH',
        'Primeira habilitação' => 'Primeira habilitação',
        'Adição ou mudança de categoria' => 'Adição ou mudança de categoria',
        'Dúvidas' => 'Dúvidas sobre o processo',
        'Outro' => 'Outro assunto',
    ];

    public function __invoke(): View
    {
        return view('paginas.contato', [
            'paginaAtiva' => 'contato',
            'classeBody' => 'pagina-interna',
            't' => Texto::daPagina('contato'),
            'assuntos' => self::ASSUNTOS,
        ]);
    }
}
