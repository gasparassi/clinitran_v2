<?php

namespace Tests\Feature;

use App\Models\Texto;
use Database\Seeders\SlideSeeder;
use Database\Seeders\TextoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Menu, carrossel, acordeão e política de privacidade sem JavaScript. */
class ComponentesSemJsTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_do_celular_e_um_checkbox(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('<input type="checkbox" id="menuAlternar" class="menu-alternar"', $html);
        $this->assertStringContainsString('<label for="menuAlternar" class="navbar-toggler btn-icone"', $html);
        $this->assertStringNotContainsString('data-bs-toggle="collapse"', $html);
    }

    public function test_carrossel_usa_radios_e_labels(): void
    {
        $html = $this->get('/')->getContent();

        // 3 slides originais: 3 rádios, só o primeiro marcado; 3 marcadores; 3 pares de setas.
        $this->assertSame(3, substr_count($html, 'class="carrossel-radio"'));
        $this->assertMatchesRegularExpression('#id="carrosselSlide1" class="carrossel-radio"\s+aria-label="Slide 1: A visão em primeiro lugar"\s+checked#', $html);
        $this->assertSame(3, preg_match_all('#<label for="carrosselSlide\d" title="Slide \d"></label>#', $html));
        $this->assertSame(3, substr_count($html, 'class="carousel-control-next" data-de='));
        // Seta "anterior" do 1º slide leva ao último; "próximo" do último volta ao 1º.
        $this->assertStringContainsString('<label for="carrosselSlide3" class="carousel-control-prev" data-de="1">', $html);
        $this->assertStringContainsString('<label for="carrosselSlide1" class="carousel-control-next" data-de="3">', $html);
        $this->assertStringNotContainsString('data-bs-ride', $html);
    }

    public function test_painel_nao_deixa_passar_do_limite_de_slides(): void
    {
        Storage::fake('uploads');
        $this->seed(SlideSeeder::class);
        $this->actingAs(\App\Models\User::factory()->create());

        \Livewire\Livewire::test(\App\Filament\Resources\Slides\Pages\ManageSlides::class)->assertActionVisible('create');

        foreach (range(4, \App\Models\Slide::MAXIMO) as $n) {
            \App\Models\Slide::create(['imagem' => "slides/{$n}.jpg", 'alt' => 'x', 'titulo' => "S{$n}", 'texto' => 'x']);
        }

        \Livewire\Livewire::test(\App\Filament\Resources\Slides\Pages\ManageSlides::class)->assertActionHidden('create');
    }

    public function test_politica_de_privacidade_e_uma_pagina(): void
    {
        $this->get('/privacidade')
            ->assertOk()
            ->assertSee('<h1 id="tituloPagina">Política de Privacidade</h1>', false)
            ->assertSee('Não usamos cookies de rastreamento.');

        foreach (['/', '/contato'] as $pagina) {
            $this->get($pagina)
                ->assertSee('href="'.route('privacidade').'"', false)
                ->assertDontSee('modalPrivacidade', false);
        }
    }

    public function test_seeder_apaga_textos_que_sairam_do_codigo(): void
    {
        $this->seed(TextoSeeder::class);
        Texto::create(['pagina' => 'global', 'chave' => 'privacidade.botao', 'secao' => 'x', 'rotulo' => 'x', 'tipo' => 'linha', 'valor' => 'Entendi']);

        $this->seed(TextoSeeder::class);

        $this->assertFalse(Texto::where('chave', 'privacidade.botao')->exists());
        $this->assertTrue(Texto::where('pagina', 'global')->where('chave', 'privacidade.titulo')->exists());
    }
}
