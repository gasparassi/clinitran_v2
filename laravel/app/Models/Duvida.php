<?php

namespace App\Models;

use App\Conteudo\DuvidasPadrao;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Uma pergunta frequente da página de dúvidas.
 *
 * @property string $pergunta
 * @property string $resposta Markdown
 * @property bool $ativo
 * @property int $ordem
 */
#[Fillable(['pergunta', 'resposta', 'ativo', 'ordem'])]
class Duvida extends Model
{
    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
            'ordem' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Pergunta nova entra no fim da lista.
        static::creating(function (Duvida $duvida) {
            if (! $duvida->ordem) {
                $duvida->ordem = (int) static::max('ordem') + 1;
            }
        });
    }

    /**
     * Perguntas ativas, em ordem. Sem nenhuma cadastrada, usa as originais.
     *
     * @return list<array{pergunta: string, resposta: string}>
     */
    public static function paraPagina(): array
    {
        if (! static::query()->exists()) {
            return DuvidasPadrao::DUVIDAS;
        }

        return static::where('ativo', true)->orderBy('ordem')->get(['pergunta', 'resposta'])
            ->map(fn (Duvida $d) => ['pergunta' => $d->pergunta, 'resposta' => $d->resposta])
            ->all();
    }
}
