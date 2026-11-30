<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cabeçalhos HTTP de todas as respostas.
 *
 * - Impede que o site seja aberto dentro de um <iframe> de outro domínio
 *   (clickjacking). No site estático isso era feito pelo tema.js.
 * - Pede ao navegador a preferência de tema do sistema (Chrome, Edge),
 *   para o primeiro acesso já vir no tema certo sem JavaScript.
 */
class CabecalhosDoSite
{
    public function handle(Request $request, Closure $next): Response
    {
        $resposta = $next($request);

        $resposta->headers->set('X-Frame-Options', 'DENY');
        $resposta->headers->set('Content-Security-Policy', "frame-ancestors 'none'", false);
        $resposta->headers->set('X-Content-Type-Options', 'nosniff');
        $resposta->headers->set('Accept-CH', 'Sec-CH-Prefers-Color-Scheme');
        $resposta->headers->set('Vary', 'Sec-CH-Prefers-Color-Scheme', false);

        return $resposta;
    }
}
