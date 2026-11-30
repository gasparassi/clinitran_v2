<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Uma cor da paleta da marca, editável pelo CMS.
 *
 * @property string $chave
 * @property string $rotulo
 * @property string $valor
 * @property int $ordem
 */
#[Fillable(['chave', 'rotulo', 'valor', 'ordem'])]
class Cor extends Model
{
    /** Formatos aceitos: chave em minúsculas com hífen; valor #RRGGBB. */
    public const FORMATO_CHAVE = '/^[a-z][a-z0-9-]*$/';

    public const FORMATO_VALOR = '/^#[0-9A-Fa-f]{6}$/';

    public const CHAVE_CACHE = 'tema.css';

    protected $table = 'cores';

    protected static function booted(): void
    {
        // Qualquer alteração na paleta invalida o CSS gerado.
        static::saved(fn () => Cache::forget(self::CHAVE_CACHE));
        static::deleted(fn () => Cache::forget(self::CHAVE_CACHE));
    }

    /**
     * Gera o bloco :root com as variáveis da paleta.
     *
     * Valores fora do formato são ignorados: o conteúdo vai direto para
     * um arquivo CSS, então nada que não seja #RRGGBB pode passar.
     */
    public static function gerarCss(): string
    {
        $linhas = static::query()->orderBy('ordem')->get()
            ->filter(fn (Cor $cor) => preg_match(self::FORMATO_CHAVE, $cor->chave)
                && preg_match(self::FORMATO_VALOR, $cor->valor))
            ->map(fn (Cor $cor) => sprintf(
                "  --cl-%s: %s;\n  --cl-%s-rgb: %s;",
                $cor->chave,
                strtoupper($cor->valor),
                $cor->chave,
                implode(', ', sscanf($cor->valor, '#%02x%02x%02x')),
            ));

        if ($linhas->isEmpty()) {
            return "/* Paleta padrão: nenhuma cor cadastrada. */\n";
        }

        return "/* Paleta da marca gerada pelo CMS. */\n:root {\n".$linhas->implode("\n")."\n}\n";
    }
}
