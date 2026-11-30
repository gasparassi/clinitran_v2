<?php

namespace App\Models;

use App\Conteudo\SlidesPadrao;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Um slide do carrossel da página inicial.
 *
 * @property string $imagem caminho no disco "uploads" (ex.: slides/abc.webp)
 * @property string $alt
 * @property string $titulo
 * @property string $texto
 * @property bool $ativo
 * @property int $ordem
 */
#[Fillable(['imagem', 'alt', 'titulo', 'texto', 'ativo', 'ordem'])]
class Slide extends Model
{
    public const DISCO = 'uploads';

    public const DIRETORIO = 'slides';

    /** O carrossel em CSS cobre até 8 slides (ver style.css, seção 6). */
    public const MAXIMO = 8;

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
            'ordem' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Slide novo entra no fim do carrossel.
        static::creating(function (Slide $slide) {
            if (! $slide->ordem) {
                $slide->ordem = (int) static::max('ordem') + 1;
            }
        });

        // Trocou a imagem: apaga o arquivo antigo para não acumular lixo.
        static::updated(function (Slide $slide) {
            if ($slide->wasChanged('imagem')) {
                static::apagarArquivo($slide->getOriginal('imagem'));
            }
        });

        static::deleted(fn (Slide $slide) => static::apagarArquivo($slide->imagem));
    }

    /** Só apaga arquivos da pasta de slides do disco de uploads. */
    private static function apagarArquivo(?string $caminho): void
    {
        if ($caminho && str_starts_with($caminho, self::DIRETORIO.'/')) {
            Storage::disk(self::DISCO)->delete($caminho);
        }
    }

    public function url(): string
    {
        return asset('uploads/'.$this->imagem);
    }

    public static function totalAtivos(): int
    {
        return static::where('ativo', true)->count();
    }

    /** Este é o único slide ativo? (o carrossel não pode ficar vazio) */
    public function eUltimoAtivo(): bool
    {
        return $this->ativo && static::totalAtivos() === 1;
    }

    /**
     * Slides ativos prontos para a view. Sem nenhum slide cadastrado,
     * usa os originais, para a página nunca ficar sem carrossel.
     *
     * @return list<array{url: string, alt: string, titulo: string, texto: string}>
     */
    public static function paraCarrossel(): array
    {
        if (! static::query()->exists()) {
            return SlidesPadrao::paraCarrossel();
        }

        return static::where('ativo', true)->orderBy('ordem')->get()
            ->map(fn (Slide $s) => [
                'url' => $s->url(),
                'alt' => $s->alt,
                'titulo' => $s->titulo,
                'texto' => $s->texto,
            ])
            ->all();
    }
}
