<?php

namespace App\Conteudo;

use App\Models\Contato;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Converte os textos do painel (Markdown) em HTML seguro.
 *
 * - HTML digitado no texto aparece como texto (não é interpretado).
 * - Links "javascript:" e semelhantes são bloqueados.
 * - {email}, {telefone}, {whatsapp} e {horario} viram os dados de contato
 *   atuais, para o texto não ficar desatualizado quando o contato mudar.
 */
final class Markdown
{
    public const MARCADORES = ['{email}', '{telefone}', '{whatsapp}', '{horario}'];

    private const OPCOES = [
        'html_input' => 'escape',
        'allow_unsafe_links' => false,
    ];

    /**
     * Uma linha de texto: só negrito, itálico e links, sem parágrafo em volta.
     * Com $contato, troca também os marcadores.
     */
    public static function emLinha(string $texto, ?Contato $contato = null): HtmlString
    {
        if ($contato) {
            $texto = self::trocarMarcadores($texto, $contato);
        }

        return new HtmlString(Str::inlineMarkdown($texto, self::OPCOES));
    }

    /** Texto com parágrafos, títulos e listas. */
    public static function paraHtml(string $texto, Contato $contato): HtmlString
    {
        return new HtmlString(Str::markdown(self::trocarMarcadores($texto, $contato), self::OPCOES));
    }

    private static function trocarMarcadores(string $texto, Contato $contato): string
    {
        return strtr($texto, [
            '{email}' => "<{$contato->email}>",   // vira link mailto:
            '{telefone}' => $contato->telefoneFormatado(),
            '{whatsapp}' => $contato->whatsappFormatado(),
            '{horario}' => $contato->horarioCurto(),
        ]);
    }
}
