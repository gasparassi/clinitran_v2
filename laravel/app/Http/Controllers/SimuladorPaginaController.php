<?php

namespace App\Http\Controllers;

use App\Conteudo\SimuladorCnh;
use App\Models\Texto;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Página do simulador "Qual exame eu preciso?", calculada no servidor.
 *
 * O formulário é um GET comum (/simulador?situacao=...&categoria=...);
 * as regras ficam em App\Conteudo\SimuladorCnh (antes no simulador.js)
 * e não são editáveis no painel: mudam só com a legislação.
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

    public function __invoke(Request $request): View
    {
        $respostas = SimuladorCnh::respostas($request->query());

        return view('paginas.simulador', [
            'paginaAtiva' => 'simulador',
            'classeBody' => 'pagina-interna',
            't' => Texto::daPagina('simulador'),
            'situacoes' => self::SITUACOES,
            'categorias' => self::CATEGORIAS,
            'permitidas' => SimuladorCnh::CATEGORIAS_PERMITIDAS,
            'dicas' => SimuladorCnh::DICAS_CATEGORIA,
            'r' => $respostas,
            'roteiro' => SimuladorCnh::roteiro($respostas, now()),
            'hoje' => now()->format('Y-m-d'),
        ]);
    }
}
