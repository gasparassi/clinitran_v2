<?php

namespace App\Http\Controllers;

use App\Support\Preferencias;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Os botões "tema claro/escuro" e "pausar animação" são links comuns:
 * gravam a escolha em cookie e voltam para a mesma página.
 */
class PreferenciasController extends Controller
{
    public function alternarTema(Request $request): RedirectResponse
    {
        $novo = Preferencias::tema($request) === 'dark' ? 'light' : 'dark';

        return redirect(Preferencias::enderecoDeVolta($request))
            ->withCookie(cookie(Preferencias::COOKIE_TEMA, $novo, Preferencias::DURACAO));
    }

    public function alternarAnimacao(Request $request): RedirectResponse
    {
        $novo = Preferencias::animacaoPausada($request) ? 'ligada' : 'pausada';

        return redirect(Preferencias::enderecoDeVolta($request))
            ->withCookie(cookie(Preferencias::COOKIE_ANIMACAO, $novo, Preferencias::DURACAO));
    }
}
