<?php

namespace Tests\Feature;

use App\Models\Cor;
use Database\Seeders\CorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TemaCssTest extends TestCase
{
    use RefreshDatabase;

    public function test_gera_as_variaveis_da_paleta_padrao(): void
    {
        $this->seed(CorSeeder::class);

        $this->get('/css/tema.css')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/css; charset=UTF-8')
            ->assertSee('--cl-laranja: #E07B2E;', false)
            ->assertSee('--cl-laranja-rgb: 224, 123, 46;', false)
            ->assertSee('--cl-placa-rgb: 255, 248, 241;', false);
    }

    public function test_troca_de_cor_aparece_sem_limpar_cache_manualmente(): void
    {
        $this->seed(CorSeeder::class);
        $this->get('/css/tema.css')->assertSee('#E07B2E');

        Cor::where('chave', 'laranja')->first()->update(['valor' => '#1D5FA6']);

        $this->get('/css/tema.css')
            ->assertSee('--cl-laranja: #1D5FA6;', false)
            ->assertSee('--cl-laranja-rgb: 29, 95, 166;', false)
            ->assertDontSee('#E07B2E');
    }

    public function test_ignora_valores_que_nao_sao_cores(): void
    {
        Cor::create(['chave' => 'laranja', 'rotulo' => 'Laranja', 'valor' => '#E07B2E']);
        Cor::create(['chave' => 'invasor', 'rotulo' => 'Inválida', 'valor' => 'red;}x']);
        Cor::create(['chave' => 'x;}body', 'rotulo' => 'Chave inválida', 'valor' => '#000000']);

        $this->get('/css/tema.css')
            ->assertSee('--cl-laranja: #E07B2E;', false)
            ->assertDontSee('invasor')
            ->assertDontSee('body');
    }

    public function test_sem_cores_cadastradas_nao_sobrescreve_nada(): void
    {
        $this->get('/css/tema.css')
            ->assertOk()
            ->assertDontSee(':root', false);
    }

    public function test_responde_304_quando_o_css_nao_mudou(): void
    {
        $this->seed(CorSeeder::class);
        $etag = $this->get('/css/tema.css')->headers->get('ETag');

        $this->get('/css/tema.css', ['If-None-Match' => $etag])->assertStatus(304);
    }

    public function test_pagina_inicial_carrega_o_tema_depois_do_style_css(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertGreaterThan(
            strpos($html, 'css/style.css'),
            strpos($html, 'css/tema.css'),
        );
    }

    public function test_seeder_nao_desfaz_cores_alteradas_pelo_cliente(): void
    {
        $this->seed(CorSeeder::class);
        Cor::where('chave', 'azul')->first()->update(['valor' => '#000080']);

        $this->seed(CorSeeder::class);

        $this->assertSame('#000080', Cor::where('chave', 'azul')->value('valor'));
    }
}
