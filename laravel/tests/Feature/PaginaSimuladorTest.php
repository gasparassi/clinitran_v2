<?php

namespace Tests\Feature;

use App\Models\Texto;
use Database\Seeders\TextoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginaSimuladorTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagina_responde_com_o_conteudo_original(): void
    {
        $response = $this->get('/simulador')
            ->assertOk()
            ->assertSee('<title>Simulador: qual exame eu preciso? | Clinitran Exames</title>', false)
            ->assertSee('<h1 id="tituloPagina">Qual exame eu preciso?</h1>', false)
            ->assertSee('Qual é a sua situação?')
            ->assertSee('Simulação informativa.')
            ->assertSee('js/simulador.js');

        $this->assertMatchesRegularExpression('#<body\s+class="pagina-interna"\s*>#', $response->getContent());
    }

    public function test_mantem_os_valores_e_ids_que_o_javascript_usa(): void
    {
        $html = $this->get('/simulador')->getContent();

        foreach (['formSimulador', 'opcoesSituacao', 'opcoesCategoria', 'dicaCategoria', 'simNascimento', 'erroNascimento', 'simRemunerada', 'resultadoSimulador', 'btnUsarSimulacao'] as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }

        foreach (['renovacao', 'primeira', 'adicao', 'mudanca', 'A', 'B', 'C', 'D', 'E'] as $valor) {
            $this->assertStringContainsString('value="'.$valor.'"', $html);
        }

        // Opções marcadas no início: Renovar e categoria B.
        $this->assertMatchesRegularExpression('#id="sitRenovacao" value="renovacao"\s+checked#', $html);
        $this->assertMatchesRegularExpression('#id="catB" value="B"\s+checked#', $html);
        $this->assertSame(2, substr_count($html, 'checked'));

        $this->assertStringContainsString('data-destino="'.route('contato').'"', $html);
    }

    public function test_textos_vem_do_banco(): void
    {
        $this->seed(TextoSeeder::class);
        Texto::where('pagina', 'simulador')->where('chave', 'resultado.botao')->first()->update(['valor' => 'Quero agendar']);

        $this->get('/simulador')->assertSee('Quero agendar');
    }

    public function test_endereco_antigo_redireciona(): void
    {
        $this->get('/paginas/simulador.html')->assertStatus(301)->assertRedirect(route('simulador'));
    }
}
