<?php

namespace App\Conteudo;

use App\Models\Slide;
use Illuminate\Support\Facades\Storage;

/**
 * Slides originais do carrossel da página inicial.
 *
 * As imagens originais ficam em public/imagens/. Ao criar os slides, elas
 * são copiadas para o disco de uploads, para todas as imagens do carrossel
 * ficarem no mesmo lugar (e poderem ser trocadas pelo painel).
 */
final class SlidesPadrao
{
    public const SLIDES = [
        [
            'arquivo' => 'slide-1.svg',
            'alt' => 'Ilustração de um volante laranja com um olho no centro, símbolo da Clinitran',
            'titulo' => 'A visão em primeiro lugar',
            'texto' => 'Enxergar bem é o primeiro passo para dirigir bem.',
        ],
        [
            'arquivo' => 'slide-2.svg',
            'alt' => 'Ilustração de uma tabela de exame de vista ao lado de uma carteira de motorista',
            'titulo' => 'Todas as categorias',
            'texto' => 'De moto a carreta: A, B, C, D e E em um só lugar.',
        ],
        [
            'arquivo' => 'slide-3.svg',
            'alt' => 'Ilustração de uma estrada com placas de trânsito ao entardecer',
            'titulo' => 'Trânsito mais seguro',
            'texto' => 'Avaliação com ética, atenção e agilidade.',
        ],
    ];

    /**
     * Apaga os slides atuais (e as imagens enviadas) e recria os originais.
     *
     * @param  array<int, array{titulo?: string, texto?: string}>  $textos  textos já editados, por posição (0, 1, 2)
     */
    public static function restaurar(array $textos = []): void
    {
        Slide::query()->get()->each->delete();

        foreach (self::SLIDES as $i => $slide) {
            $destino = Slide::DIRETORIO.'/'.$slide['arquivo'];
            Storage::disk(Slide::DISCO)->put($destino, file_get_contents(public_path('imagens/'.$slide['arquivo'])));

            Slide::create([
                'imagem' => $destino,
                'alt' => $slide['alt'],
                'titulo' => $textos[$i]['titulo'] ?? $slide['titulo'],
                'texto' => $textos[$i]['texto'] ?? $slide['texto'],
                'ativo' => true,
                'ordem' => $i + 1,
            ]);
        }
    }

    /**
     * Slides originais prontos para a view, usados quando a tabela está vazia.
     *
     * @return list<array{url: string, alt: string, titulo: string, texto: string}>
     */
    public static function paraCarrossel(): array
    {
        return array_map(fn (array $s) => [
            'url' => asset('imagens/'.$s['arquivo']),
            'alt' => $s['alt'],
            'titulo' => $s['titulo'],
            'texto' => $s['texto'],
        ], self::SLIDES);
    }
}
