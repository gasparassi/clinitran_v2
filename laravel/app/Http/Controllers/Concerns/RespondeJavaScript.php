<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Gera um arquivo .js que define window.<variavel> com dados do banco.
 *
 * É um arquivo (e não um <script> na página) porque a Content Security
 * Policy só aceita scripts servidos pelo próprio site.
 */
trait RespondeJavaScript
{
    protected function respostaJavaScript(Request $request, string $variavel, string $comentario, array $dados): Response
    {
        // JSON_HEX_* impede que um valor feche a string ou insira HTML.
        $json = json_encode(
            $dados,
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
        );

        $js = "/* {$comentario} */\nwindow.{$variavel} = Object.freeze({$json});\n";

        // O navegador sempre confere se mudou, mas só baixa de novo se o ETag mudar.
        $resposta = response($js, 200, [
            'Content-Type' => 'text/javascript; charset=UTF-8',
            'Cache-Control' => 'no-cache, public',
        ])->setEtag(md5($js));

        $resposta->isNotModified($request);

        return $resposta;
    }
}
