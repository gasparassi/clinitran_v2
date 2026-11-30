<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Perguntas frequentes da página de dúvidas. */
    public function up(): void
    {
        Schema::create('duvidas', function (Blueprint $table) {
            $table->id();
            $table->string('pergunta', 200);
            $table->text('resposta');                 // Markdown
            $table->boolean('ativo')->default(true);
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('duvidas');
    }
};
