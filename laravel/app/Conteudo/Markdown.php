<?php

namespace App\Conteudo;

use App\Models\Contato;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Converte os textos formatados do painel (Markdown) em HTML seguro.
 *
 * - HTML digitado no texto aparece como texto (não é interpretado).
 * - Links "javascript:" e semelhantes são bloqueados.
 * - {email}, {telefone} e {whatsapp} viram os dados de contato atuais,
 *   para o texto não ficar desatualizado quando o contato mudar.
 */
final class Markdown
{
    public const MARCADORES = ['{email}', '{telefone}', '{whatsapp}'];

    /** Só negrito, itálico e links, sem parágrafo em volta (para uma linha de texto). */
    public static function emLinha(string $texto): HtmlString
    {
        return new HtmlString(Str::inlineMarkdown($texto, [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]));
    }

    public static function paraHtml(string $texto, Contato $contato): HtmlString
    {
        $texto = strtr($texto, [
            '{email}' => "<{$contato->email}>",   // vira link mailto:
            '{telefone}' => $contato->telefoneFormatado(),
            '{whatsapp}' => $contato->whatsappFormatado(),
        ]);

        return new HtmlString(Str::markdown($texto, [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]));
    }
}
