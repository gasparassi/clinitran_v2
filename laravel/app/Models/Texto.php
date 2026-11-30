<?php

namespace App\Models;

use App\Conteudo\TextosPadrao;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Um texto editável do site.
 *
 * @property string $pagina
 * @property string $chave
 * @property string $secao
 * @property string $rotulo
 * @property string $tipo
 * @property string $valor
 * @property int $ordem
 */
#[Fillable(['pagina', 'chave', 'secao', 'rotulo', 'tipo', 'valor', 'ordem'])]
class Texto extends Model
{
    public const TIPOS = [
        'linha' => 'Uma linha',
        'paragrafo' => 'Parágrafo',
        'lista' => 'Lista (um item por linha)',
        'markdown' => 'Texto formatado (Markdown)',
        'numero' => 'Número',
        'imagem' => 'Imagem',
    ];

    /** Imagens: caminho a partir de public/ (ex.: imagens/clinica.svg). */
    public const DISCO_IMAGENS = 'site';

    /** Pasta das imagens enviadas pelo painel (dentro de public/). */
    public const DIRETORIO_IMAGENS = 'uploads/paginas';

    protected static function booted(): void
    {
        // Alterou um texto: o cache daquela página deixa de valer.
        $limpar = fn (Texto $texto) => Cache::forget(self::chaveCache($texto->pagina));

        static::saved($limpar);
        static::deleted($limpar);

        // Trocou uma imagem: apaga a enviada antes. Só apaga o que está em
        // uploads/paginas, nunca as imagens originais do site.
        static::updated(function (Texto $texto) {
            if ($texto->tipo === 'imagem' && $texto->wasChanged('valor')) {
                static::apagarImagemEnviada($texto->getOriginal('valor'));
            }
        });
        static::deleted(function (Texto $texto) {
            if ($texto->tipo === 'imagem') {
                static::apagarImagemEnviada($texto->valor);
            }
        });
    }

    private static function apagarImagemEnviada(?string $caminho): void
    {
        if ($caminho && str_starts_with($caminho, self::DIRETORIO_IMAGENS.'/')) {
            Storage::disk(self::DISCO_IMAGENS)->delete($caminho);
        }
    }

    public static function chaveCache(string $pagina): string
    {
        return "textos.{$pagina}";
    }

    /**
     * Todos os textos de uma página, [chave => valor].
     *
     * Começa pelos textos originais e sobrepõe o que estiver no banco, então
     * a página nunca fica com um buraco se faltar alguma linha.
     *
     * @return array<string, string>
     */
    public static function daPagina(string $pagina): array
    {
        return Cache::rememberForever(self::chaveCache($pagina), function () use ($pagina) {
            $padrao = array_map(fn (array $d) => $d['valor'], TextosPadrao::da($pagina));

            $doBanco = static::query()
                ->where('pagina', $pagina)
                ->pluck('valor', 'chave')
                ->all();

            return array_merge($padrao, $doBanco);
        });
    }

    /**
     * Converte um texto do tipo lista em itens, ignorando linhas vazias.
     *
     * @return list<string>
     */
    public static function itens(string $valor): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\R/', $valor)),
            fn (string $item) => $item !== '',
        ));
    }

    public function valorOriginal(): ?string
    {
        return TextosPadrao::valor($this->pagina, $this->chave);
    }
}
