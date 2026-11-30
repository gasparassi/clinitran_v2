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
            ->assertDontSee('js/simulador.js')
            // Já vem com o roteiro padrão (renovação, categoria B).
            ->assertSee('<strong>Exame médico</strong>', false)
            ->assertSee('Informe a data de nascimento para calcular.');

        $this->assertMatchesRegularExpression('#<body\s+class="pagina-interna"\s*>#', $response->getContent());
    }

    public function test_formulario_get_com_os_valores_das_opcoes(): void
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

        $this->assertStringContainsString('action="'.route('simulador').'#resultadoTitulo" method="get"', $html);
        $this->assertStringContainsString('name="nascimento"', $html);
        $this->assertStringContainsString('name="remunerada" value="1"', $html);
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

    public function test_envio_mostra_o_roteiro_calculado_e_mantem_as_respostas(): void
    {
        $html = $this->get('/simulador?situacao=mudanca&categoria=D&nascimento=2006-01-01&remunerada=1')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#id="sitMudanca" value="mudanca"\s+checked#', $html);
        $this->assertMatchesRegularExpression('#id="catD" value="D"\s+checked#', $html);
        $this->assertStringContainsString('value="2006-01-01"', $html);
        $this->assertMatchesRegularExpression('#name="remunerada" value="1"\s+checked#', $html);
        $this->assertStringContainsString('<strong>Exame toxicológico</strong>', $html);
        $this->assertStringContainsString('exigem idade mínima de 21 anos', $html);
        $this->assertStringContainsString(e(route('contato', ['assunto' => 'Adição ou mudança de categoria', 'mensagem' => 'Olá! Fiz a simulação no site: Mudança de categoria, categoria D, com atividade remunerada. Gostaria de agendar.'])), $html);
    }

    public function test_data_invalida_mostra_o_erro_no_campo(): void
    {
        $this->get('/simulador?nascimento=2015-01-01')
            ->assertSee('is-invalid', false)
            ->assertSee('É preciso ter pelo menos 18 anos para dirigir.');
    }

    public function test_avisa_quando_a_categoria_foi_ajustada(): void
    {
        $this->get('/simulador?situacao=mudanca&categoria=A')
            ->assertSee('A categoria foi ajustada: para mudar categoria, as opções são C, D, E.');
    }
}
