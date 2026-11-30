<?php

namespace Database\Seeders;

use App\Models\Contato;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

/**
 * Grava os dados de contato originais, só se ainda não houver nenhum.
 */
class ContatoSeeder extends Seeder
{
    public function run(): void
    {
        if (Contato::query()->exists()) {
            return;
        }

        Contato::create(Contato::PADRAO);

        // O DatabaseSeeder desliga os eventos dos models, então limpamos o cache aqui.
        Cache::forget(Contato::CHAVE_CACHE);
    }
}
