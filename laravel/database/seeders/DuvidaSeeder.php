<?php

namespace Database\Seeders;

use App\Conteudo\DuvidasPadrao;
use App\Models\Duvida;
use Illuminate\Database\Seeder;

/**
 * Cria as perguntas originais, só se não houver nenhuma:
 * nunca altera a lista montada pelo cliente.
 */
class DuvidaSeeder extends Seeder
{
    public function run(): void
    {
        if (Duvida::query()->exists()) {
            return;
        }

        DuvidasPadrao::restaurar();
    }
}
