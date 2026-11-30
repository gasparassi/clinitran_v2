<?php

namespace Database\Seeders;

use App\Models\Cor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

/**
 * Paleta original da marca (a mesma de public/css/style.css).
 * Pode rodar várias vezes: só cria as cores que faltam, sem desfazer
 * o que o cliente já alterou pelo CMS.
 */
class CorSeeder extends Seeder
{
    public const PALETA = [
        ['chave' => 'laranja',           'rotulo' => 'Laranja (principal)',        'valor' => '#E07B2E'],
        ['chave' => 'laranja-escuro',    'rotulo' => 'Laranja escuro (botões)',    'valor' => '#B85A16'],
        ['chave' => 'laranja-profundo',  'rotulo' => 'Laranja profundo',           'valor' => '#9C4A10'],
        ['chave' => 'dourado',           'rotulo' => 'Dourado (secundária)',       'valor' => '#C9A227'],
        ['chave' => 'azul',              'rotulo' => 'Azul (destaque)',            'valor' => '#1D5FA6'],
        ['chave' => 'asfalto',           'rotulo' => 'Asfalto (texto escuro)',     'valor' => '#2B2F36'],
        ['chave' => 'asfalto-profundo',  'rotulo' => 'Asfalto profundo (fundos)', 'valor' => '#1A1C21'],
        ['chave' => 'placa',             'rotulo' => 'Branco da placa (fundo)',    'valor' => '#FFF8F1'],
    ];

    public function run(): void
    {
        foreach (self::PALETA as $ordem => $cor) {
            Cor::firstOrCreate(
                ['chave' => $cor['chave']],
                ['rotulo' => $cor['rotulo'], 'valor' => $cor['valor'], 'ordem' => $ordem],
            );
        }

        // O DatabaseSeeder desliga os eventos dos models, então limpamos o cache aqui.
        Cache::forget(Cor::CHAVE_CACHE);
    }
}
