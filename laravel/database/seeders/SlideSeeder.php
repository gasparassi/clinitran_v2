<?php

namespace Database\Seeders;

use App\Conteudo\SlidesPadrao;
use App\Models\Slide;
use Illuminate\Database\Seeder;

/**
 * Cria os slides originais, mas só se não houver nenhum slide:
 * nunca apaga nem altera o carrossel montado pelo cliente.
 */
class SlideSeeder extends Seeder
{
    public function run(): void
    {
        if (Slide::query()->exists()) {
            return;
        }

        SlidesPadrao::restaurar();
    }
}
