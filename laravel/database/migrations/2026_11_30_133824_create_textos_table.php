<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Textos editáveis do site, um por linha: (pagina, chave) => valor.
     * Os valores padrão e a lista de chaves ficam em App\Conteudo\TextosPadrao.
     */
    public function up(): void
    {
        Schema::create('textos', function (Blueprint $table) {
            $table->id();
            $table->string('pagina', 40);         // ex.: inicio
            $table->string('chave', 80);          // ex.: hero.titulo
            $table->string('secao', 80);          // agrupamento no painel
            $table->string('rotulo', 120);        // nome mostrado no painel
            $table->string('tipo', 20);           // linha | paragrafo | lista
            $table->text('valor');
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->timestamps();

            $table->unique(['pagina', 'chave']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('textos');
    }
};
