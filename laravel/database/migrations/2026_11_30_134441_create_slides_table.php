<?php

use App\Conteudo\SlidesPadrao;
use App\Models\Texto;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Chaves que existiam na tabela textos antes de os slides terem tabela própria. */
    private const CHAVES_ANTIGAS = [
        'slide_1.titulo', 'slide_1.texto',
        'slide_2.titulo', 'slide_2.texto',
        'slide_3.titulo', 'slide_3.texto',
    ];

    public function up(): void
    {
        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->string('imagem');                 // caminho no disco "uploads"
            $table->string('alt', 200);               // descrição para leitor de tela
            $table->string('titulo', 150);
            $table->string('texto', 150);
            $table->boolean('ativo')->default(true);
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->timestamps();
        });

        $this->moverTextosAntigos();
    }

    /**
     * Os títulos e textos dos slides ficavam em "textos". Se já existirem
     * (talvez editados pelo cliente), viram slides com as imagens originais.
     */
    private function moverTextosAntigos(): void
    {
        if (! Schema::hasTable('textos')) {
            return;
        }

        $antigos = DB::table('textos')
            ->where('pagina', 'inicio')
            ->whereIn('chave', self::CHAVES_ANTIGAS)
            ->pluck('valor', 'chave');

        if ($antigos->isEmpty()) {
            return;
        }

        $textos = [];
        foreach ([1, 2, 3] as $n) {
            $textos[$n - 1] = array_filter([
                'titulo' => $antigos["slide_{$n}.titulo"] ?? null,
                'texto' => $antigos["slide_{$n}.texto"] ?? null,
            ]);
        }

        SlidesPadrao::restaurar($textos);

        DB::table('textos')->where('pagina', 'inicio')->whereIn('chave', self::CHAVES_ANTIGAS)->delete();
        Cache::forget(Texto::chaveCache('inicio'));
    }

    public function down(): void
    {
        Schema::dropIfExists('slides');
    }
};
