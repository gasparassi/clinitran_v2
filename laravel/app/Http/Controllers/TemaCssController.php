<?php

namespace App\Http\Controllers;

use App\Models\Cor;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * Serve /css/tema.css com as cores da marca vindas do banco.
 *
 * É um arquivo CSS (e não um <style> na página) porque a Content Security
 * Policy do site só aceita estilos servidos pelo próprio domínio.
 * O conteúdo fica em cache até alguém alterar a paleta (ver Cor::booted).
 */
class TemaCssController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $css = Cache::rememberForever(Cor::CHAVE_CACHE, fn () => Cor::gerarCss());

        // O navegador sempre confere se mudou (no-cache), mas só baixa de
        // novo quando o ETag for diferente: troca de cor aparece na hora.
        $resposta = response($css, 200, [
            'Content-Type' => 'text/css; charset=UTF-8',
            'Cache-Control' => 'no-cache, public',
        ])->setEtag(md5($css));

        $resposta->isNotModified($request);

        return $resposta;
    }
}
