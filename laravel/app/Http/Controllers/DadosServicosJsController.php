<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RespondeJavaScript;
use App\Models\Servico;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Serve /js/dados-servicos.js com os serviços ativos do painel.
 * O js/dados.js usa window.CLINITRAN_SERVICOS quando ele existe.
 */
class DadosServicosJsController extends Controller
{
    use RespondeJavaScript;

    public function __invoke(Request $request): Response
    {
        return $this->respostaJavaScript(
            $request,
            'CLINITRAN_SERVICOS',
            'Serviços definidos no painel.',
            Servico::paraJavaScript(),
        );
    }
}
