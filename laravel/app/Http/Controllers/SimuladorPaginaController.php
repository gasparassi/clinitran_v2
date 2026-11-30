<?php

namespace App\Http\Controllers;

use App\Models\Texto;
use Illuminate\View\View;

/**
 * Página do simulador "Qual exame eu preciso?".
 *
 * As regras (exames por situação, validade por idade, documentos) ficam no
 * js/simulador.js e não são editáveis no painel: mudam só com a legislação.
 * Os valores das opções (renovacao, A, B...) também são usados pelo JS.
 */
class SimuladorPaginaController extends Controller
{
    public const SITUACOES = [
        'renovacao' => ['id' => 'sitRenovacao', 'icone' => 'bi-arrow-repeat', 'rotulo' => 'Renovar'],
        'primeira' => ['id' => 'sitPrimeira', 'icone' => 'bi-person-vcard', 'rotulo' => 'Primeira CNH'],
        'adicao' => ['id' => 'sitAdicao', 'icone' => 'bi-plus-circle', 'rotulo' => 'Adicionar categoria'],
        'mudanca' => ['id' => 'sitMudanca', 'icone' => 'bi-truck', 'rotulo' => 'Mudar categoria'],
    ];

    public const CATEGORIAS = [
        'A' => 'Motos',
        'B' => 'Carros',
        'C' => 'Caminhões',
        'D' => 'Ônibus e vans',
        'E' => 'Carretas',
    ];

    public function __invoke(): View
    {
        return view('paginas.simulador', [
            'paginaAtiva' => 'simulador',
            'classeBody' => 'pagina-interna',
            't' => Texto::daPagina('simulador'),
            'situacoes' => self::SITUACOES,
            'categorias' => self::CATEGORIAS,
        ]);
    }
}
