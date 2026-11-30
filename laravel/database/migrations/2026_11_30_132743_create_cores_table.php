<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Paleta da marca. Cada linha vira a variável CSS --cl-{chave}
     * (e --cl-{chave}-rgb) no arquivo /css/tema.css.
     */
    public function up(): void
    {
        Schema::create('cores', function (Blueprint $table) {
            $table->id();
            $table->string('chave', 40)->unique();   // ex.: laranja
            $table->string('rotulo', 80);            // ex.: Laranja (principal)
            $table->char('valor', 7);                // ex.: #E07B2E
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cores');
    }
};
