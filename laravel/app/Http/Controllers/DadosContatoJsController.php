<?php

namespace App\Http\Controllers;

use App\Models\Contato;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Serve /js/dados-contato.js com os dados de contato do painel.
 *
 * É um arquivo (e não um <script> na página) porque a Content Security
 * Policy só aceita scripts servidos pelo próprio site. O js/dados.js usa
 * window.CLINITRAN_CONTATO quando ele existe.
 */
class DadosContatoJsController extends Controller
{
    public function __invoke(Request $request): Response
    {
        // JSON_HEX_* impede que um valor feche a string ou insira HTML.
        $json = json_encode(
            Contato::atual()->paraJavaScript(),
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
        );

        $js = "/* Dados de contato definidos no painel. */\nwindow.CLINITRAN_CONTATO = Object.freeze({$json});\n";

        $resposta = response($js, 200, [
            'Content-Type' => 'text/javascript; charset=UTF-8',
            'Cache-Control' => 'no-cache, public',
        ])->setEtag(md5($js));

        $resposta->isNotModified($request);

        return $resposta;
    }
}
