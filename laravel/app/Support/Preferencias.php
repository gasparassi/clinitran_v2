<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Preferências do visitante guardadas em cookie (sem JavaScript):
 * tema claro/escuro e animação de fundo ligada/pausada.
 */
final class Preferencias
{
    public const COOKIE_TEMA = 'tema';

    public const COOKIE_ANIMACAO = 'animacao';

    /** Um ano, em minutos. */
    public const DURACAO = 60 * 24 * 365;

    /**
     * "dark" ou "light". Sem escolha salva, segue o sistema quando o navegador
     * informa (cabeçalho Sec-CH-Prefers-Color-Scheme, pedido em Accept-CH);
     * senão, claro.
     */
    public static function tema(Request $request): string
    {
        $salvo = $request->cookie(self::COOKIE_TEMA);

        if (in_array($salvo, ['dark', 'light'], true)) {
            return $salvo;
        }

        return $request->header('Sec-CH-Prefers-Color-Scheme') === 'dark' ? 'dark' : 'light';
    }

    public static function animacaoPausada(Request $request): bool
    {
        return $request->cookie(self::COOKIE_ANIMACAO) === 'pausada';
    }

    /**
     * Endereço para onde voltar depois de alternar uma preferência.
     * Só aceita caminhos do próprio site (evita redirecionar para fora).
     */
    public static function enderecoDeVolta(Request $request): string
    {
        $voltar = (string) $request->query('voltar', '/');

        $ehCaminhoLocal = str_starts_with($voltar, '/')
            && ! str_starts_with($voltar, '//')
            && ! str_contains($voltar, '\\')
            && ! preg_match('/[\x00-\x1F]/', $voltar);

        return $ehCaminhoLocal ? $voltar : '/';
    }
}
