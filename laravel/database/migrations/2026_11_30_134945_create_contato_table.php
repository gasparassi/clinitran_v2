<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dados de contato da clínica. Tabela de uma linha só (ver Contato::atual).
     */
    public function up(): void
    {
        Schema::create('contato', function (Blueprint $table) {
            $table->id();
            $table->string('whatsapp', 11);          // só dígitos, com DDD: 27998330777
            $table->string('telefone', 11);          // só dígitos, com DDD: 2731203502
            $table->string('email', 120);
            $table->string('endereco', 255);         // completo, usado no mapa
            $table->string('endereco_curto', 100);   // rodapé
            $table->unsignedTinyInteger('abre');     // hora em que abre (seg. a sex.)
            $table->unsignedTinyInteger('fecha');    // hora em que fecha
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contato');
    }
};
