<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RespondeJavaScript;
use App\Models\Contato;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Serve /js/dados-contato.js com os dados de contato do painel.
 * O js/dados.js usa window.CLINITRAN_CONTATO quando ele existe.
 */
class DadosContatoJsController extends Controller
{
    use RespondeJavaScript;

    public function __invoke(Request $request): Response
    {
        return $this->respostaJavaScript(
            $request,
            'CLINITRAN_CONTATO',
            'Dados de contato definidos no painel.',
            Contato::atual()->paraJavaScript(),
        );
    }
}
