<?php

namespace Database\Seeders;

use App\Conteudo\ServicosPadrao;
use App\Models\Servico;
use Illuminate\Database\Seeder;

/**
 * Cria os serviços originais, só se não houver nenhum:
 * nunca altera a lista montada pelo cliente.
 */
class ServicoSeeder extends Seeder
{
    public function run(): void
    {
        if (Servico::query()->exists()) {
            return;
        }

        ServicosPadrao::restaurar();
    }
}
