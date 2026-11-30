<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginaInicialTest extends TestCase
{
    use RefreshDatabase;

    public function test_mostra_o_conteudo_principal(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Clinitran Exames | Exames médicos e psicotécnicos para CNH em Colatina (ES)</title>', false)
            ->assertSee('Sua CNH começa com um bom exame.')
            ->assertSee('A visão em primeiro lugar')
            ->assertSee('Pronto para agendar o seu exame?');
    }

    public function test_marca_inicio_como_pagina_atual_no_menu(): void
    {
        $this->get('/')->assertSee('aria-current="page"', false);
    }

    public function test_pagina_inicial_nao_tem_script_proprio(): void
    {
        // Destaques, vídeo, carrossel e efeitos agora são Blade/CSS.
        $this->get('/')->assertDontSee('js/inicio.js');
    }

    public function test_mantem_a_politica_de_seguranca_de_conteudo(): void
    {
        $this->get('/')->assertSee("style-src 'self'", false);
    }

    public function test_endereco_antigo_redireciona_para_a_raiz(): void
    {
        $this->get('/index.html')->assertRedirect('/')->assertStatus(301);
    }
}
