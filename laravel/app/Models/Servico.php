<?php

namespace App\Models;

use App\Conteudo\ServicosPadrao;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Um serviço da clínica (cards da página de serviços e destaques da inicial).
 *
 * @property int $id
 * @property string $titulo
 * @property string $categoria
 * @property string $assunto
 * @property string $icone
 * @property bool $destaque
 * @property string $resumo
 * @property string $descricao
 * @property list<string> $itens
 * @property string $publico
 * @property bool $ativo
 * @property int $ordem
 */
#[Fillable(['titulo', 'categoria', 'assunto', 'icone', 'destaque', 'resumo', 'descricao', 'itens', 'publico', 'ativo', 'ordem'])]
class Servico extends Model
{
    /** Categorias dos filtros da página de serviços (os botões ficam no HTML). */
    public const CATEGORIAS = [
        'exames' => 'Exames',
        'habilitacao' => 'Habilitação',
        'orientacao' => 'Orientação',
    ];

    /** Ícones disponíveis no painel (Bootstrap Icons, que o site já carrega). */
    public const ICONES = [
        'bi-eye' => 'Olho (visão)',
        'bi-clipboard2-check' => 'Prancheta com check',
        'bi-arrow-repeat' => 'Setas (renovação)',
        'bi-person-vcard' => 'Carteira de identificação',
        'bi-truck' => 'Caminhão',
        'bi-car-front' => 'Carro',
        'bi-bicycle' => 'Bicicleta / moto',
        'bi-bus-front' => 'Ônibus',
        'bi-info-circle' => 'Informação',
        'bi-question-circle' => 'Pergunta',
        'bi-heart-pulse' => 'Coração (saúde)',
        'bi-activity' => 'Sinais vitais',
        'bi-ear' => 'Ouvido (audição)',
        'bi-file-earmark-medical' => 'Documento médico',
        'bi-shield-check' => 'Escudo (segurança)',
        'bi-signpost-split' => 'Placa (caminhos)',
        'bi-calendar-check' => 'Calendário',
        'bi-people' => 'Pessoas',
    ];

    protected function casts(): array
    {
        return [
            'itens' => 'array',
            'destaque' => 'boolean',
            'ativo' => 'boolean',
            'ordem' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Serviço novo entra no fim da lista.
        static::creating(function (Servico $servico) {
            if (! $servico->ordem) {
                $servico->ordem = (int) static::max('ordem') + 1;
            }
        });
    }

    /**
     * Serviços ativos no formato que o JavaScript espera (o mesmo do antigo
     * CLINITRAN.servicos). Sem nenhum cadastrado, usa os originais.
     *
     * @return list<array<string, mixed>>
     */
    public static function paraJavaScript(): array
    {
        if (! static::query()->exists()) {
            return ServicosPadrao::SERVICOS;
        }

        return static::where('ativo', true)->orderBy('ordem')->get()
            ->map(fn (Servico $s) => [
                'id' => $s->id,
                'titulo' => $s->titulo,
                'categoria' => $s->categoria,
                'assunto' => $s->assunto,
                'icone' => $s->icone,
                'destaque' => $s->destaque,
                'resumo' => $s->resumo,
                'descricao' => $s->descricao,
                'itens' => array_values($s->itens ?? []),
                'publico' => $s->publico,
            ])
            ->all();
    }
}
