<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servicos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 80);
            $table->string('categoria', 20);          // ver Servico::CATEGORIAS
            $table->string('assunto', 60);            // opção do formulário de contato
            $table->string('icone', 40);              // ver Servico::ICONES
            $table->boolean('destaque')->default(false); // aparece na página inicial
            $table->string('resumo', 160);            // texto do card
            $table->text('descricao');                // texto do modal
            $table->json('itens');                    // "O que inclui"
            $table->string('publico', 120);           // "Para quem"
            $table->boolean('ativo')->default(true);
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servicos');
    }
};
