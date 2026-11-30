<?php

namespace App\Models;

use App\Conteudo\ServicosPadrao;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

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
     * Serviços ativos, em ordem, como models. Sem nenhum cadastrado, usa os
     * originais (não salvos), para o site nunca ficar sem serviços.
     *
     * @return Collection<int, Servico>
     */
    public static function doSite(): Collection
    {
        if (! static::query()->exists()) {
            return collect(ServicosPadrao::SERVICOS)
                ->map(fn (array $s) => (new static)->forceFill([...$s, 'ativo' => true]));
        }

        return static::where('ativo', true)->orderBy('ordem')->get();
    }

    /**
     * Filtro da página de serviços (antes no servicos.js): categoria e busca
     * sem diferenciar acentos nem maiúsculas, em título, resumo e itens.
     *
     * @param  Collection<int, Servico>  $servicos
     * @return Collection<int, Servico>
     */
    public static function filtrar(Collection $servicos, ?string $categoria, ?string $busca): Collection
    {
        $termo = self::normalizar((string) $busca);

        return $servicos
            ->filter(fn (Servico $s) => ! $categoria || $s->categoria === $categoria)
            ->filter(fn (Servico $s) => $termo === '' || str_contains(
                self::normalizar($s->titulo.' '.$s->resumo.' '.implode(' ', $s->itens ?? [])),
                $termo,
            ))
            ->values();
    }

    private static function normalizar(string $texto): string
    {
        return mb_strtolower(trim(Str::ascii($texto)));
    }

    public function nomeCategoria(): string
    {
        return self::CATEGORIAS[$this->categoria] ?? $this->categoria;
    }

    /** Link "Quero agendar": formulário de contato já com assunto e mensagem. */
    public function linkAgendar(): string
    {
        return route('contato', [
            'assunto' => $this->assunto,
            'mensagem' => "Olá! Gostaria de agendar: {$this->titulo}.",
        ]);
    }
}
