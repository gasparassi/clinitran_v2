<?php

namespace Tests\Feature;

use App\Conteudo\ServicosPadrao;
use App\Filament\Resources\Servicos\Pages\ManageServicos;
use App\Models\Servico;
use App\Models\Texto;
use App\Models\User;
use Database\Seeders\ServicoSeeder;
use Database\Seeders\TextoSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ServicosTest extends TestCase
{
    use RefreshDatabase;

    /** Lê o JSON de window.CLINITRAN_SERVICOS = Object.freeze([...]); */
    private function servicosDoJs(): array
    {
        $js = $this->get('/js/dados-servicos.js')->assertOk()->getContent();
        preg_match('/Object\.freeze\((.*)\);\s*$/s', $js, $m);

        return json_decode($m[1], true, flags: JSON_THROW_ON_ERROR);
    }

    private function dadosDoServico(array $extra = []): array
    {
        return array_merge([
            'titulo' => 'Exame toxicológico',
            'categoria' => 'exames',
            'icone' => 'bi-file-earmark-medical',
            'assunto' => 'Adição ou mudança de categoria',
            'resumo' => 'Exame obrigatório para as categorias C, D e E.',
            'descricao' => 'Coleta de cabelo ou pelos para análise em laboratório.',
            // Formato interno do repeater "simples" do Filament; no banco fica
            // só a lista de textos (conferido em test_criar_servico_pelo_painel).
            'itens' => [['item' => 'Coleta no local'], ['item' => 'Resultado em até 15 dias']],
            'publico' => 'motoristas das categorias C, D e E',
            'destaque' => false,
            'ativo' => true,
        ], $extra);
    }

    // ---------- Página ----------

    public function test_pagina_responde_com_o_conteudo_original(): void
    {
        $this->get('/servicos')
            ->assertOk()
            ->assertSee('<title>Serviços | Clinitran Exames</title>', false)
            ->assertSee('<h1 id="tituloPagina">Nossos serviços</h1>', false)
            ->assertSee('toque em <strong>Saiba mais</strong> para ver', false)
            ->assertSee('data-categoria="habilitacao"', false)
            ->assertSee('<li class="breadcrumb-item active" aria-current="page">Serviços</li>', false);
    }

    public function test_mantem_os_ids_e_destinos_que_o_javascript_usa(): void
    {
        $response = $this->get('/servicos');

        foreach (['listaServicos', 'buscaServico', 'resultadoBusca', 'modalServico', 'modalServicoTitulo', 'modalServicoDescricao', 'modalServicoItens', 'modalServicoPublico', 'modalServicoIcone', 'btnAgendarServico'] as $id) {
            $response->assertSee('id="'.$id.'"', false);
        }

        $response->assertSee('data-destino="'.route('contato').'"', false)
            ->assertSee('js/dados-servicos.js')
            ->assertSee('js/servicos.js');

        $this->assertMatchesRegularExpression('#<body\s+class="pagina-interna"\s*>#', $response->getContent());
    }

    public function test_cabecalho_escapa_html_mas_aceita_negrito(): void
    {
        $this->seed(TextoSeeder::class);
        Texto::where('pagina', 'servicos')->where('chave', 'cabecalho.texto')
            ->first()->update(['valor' => '**Importante** <script>alert(1)</script>']);

        $this->get('/servicos')
            ->assertSee('<strong>Importante</strong>', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_pagina_inicial_leva_os_destaques_para_a_nova_pagina(): void
    {
        $this->get('/')
            ->assertSee('data-destino="'.route('servicos').'"', false)
            ->assertDontSee('paginas/servicos.html');
    }

    public function test_endereco_antigo_redireciona_mantendo_o_servico(): void
    {
        $this->get('/paginas/servicos.html?servico=2')
            ->assertStatus(301)
            ->assertRedirect(route('servicos', ['servico' => 2]));
    }

    // ---------- Dados para o JavaScript ----------

    public function test_sem_servicos_no_banco_entrega_os_originais(): void
    {
        $servicos = $this->servicosDoJs();

        $this->assertCount(6, $servicos);
        $this->assertSame('Exame médico', $servicos[0]['titulo']);
    }

    public function test_seeder_mantem_os_ids_originais(): void
    {
        $this->seed(ServicoSeeder::class);

        $this->assertSame([1, 2, 3, 4, 5, 6], Servico::orderBy('id')->pluck('id')->all());
        $this->assertSame(ServicosPadrao::SERVICOS[1]['itens'], Servico::find(2)->itens);
    }

    public function test_js_tem_o_mesmo_formato_do_antigo_dados_js(): void
    {
        $this->seed(ServicoSeeder::class);

        $this->assertSame(ServicosPadrao::SERVICOS, $this->servicosDoJs());
    }

    public function test_js_respeita_ativo_e_ordem(): void
    {
        $this->seed(ServicoSeeder::class);
        Servico::find(1)->update(['ativo' => false]);
        Servico::find(6)->update(['ordem' => 0]);

        $titulos = array_column($this->servicosDoJs(), 'titulo');

        $this->assertNotContains('Exame médico', $titulos);
        $this->assertSame('Orientação completa', $titulos[0]);
    }

    public function test_js_nao_deixa_texto_escapar_da_string(): void
    {
        $this->seed(ServicoSeeder::class);
        Servico::find(1)->update(['titulo' => '"]});alert(1)</script>']);

        $js = $this->get('/js/dados-servicos.js')->getContent();

        $this->assertStringNotContainsString('"]});alert', $js);
        $this->assertStringNotContainsString('</script>', $js);
    }

    // ---------- Painel ----------

    public function test_visitante_sem_login_e_mandado_para_o_login(): void
    {
        $this->get('/admin/servicos')->assertRedirect('/admin/login');
    }

    public function test_criar_servico_pelo_painel(): void
    {
        $this->seed(ServicoSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageServicos::class)
            ->callAction('create', data: $this->dadosDoServico())
            ->assertHasNoFormErrors();

        $novo = Servico::where('titulo', 'Exame toxicológico')->firstOrFail();
        $this->assertSame(7, $novo->ordem);
        $this->assertSame(['Coleta no local', 'Resultado em até 15 dias'], $novo->itens);
        $this->assertContains('Exame toxicológico', array_column($this->servicosDoJs(), 'titulo'));
    }

    public function test_painel_recusa_valores_fora_das_listas(): void
    {
        $this->seed(ServicoSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageServicos::class)
            ->callAction('create', data: $this->dadosDoServico([
                'categoria' => 'inventada',
                'icone' => 'bi-x" onmouseover="alert(1)',
                'assunto' => 'Qualquer coisa',
                'itens' => [],
            ]))
            ->assertHasFormErrors(['categoria', 'icone', 'assunto', 'itens']);

        $this->assertSame(6, Servico::count());
    }

    public function test_editar_servico_pelo_painel(): void
    {
        $this->seed(ServicoSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageServicos::class)
            ->callAction(TestAction::make('edit')->table(Servico::find(3)), data: ['resumo' => 'Renove sem complicação.'])
            ->assertHasNoFormErrors();

        $this->assertSame('Renove sem complicação.', Servico::find(3)->resumo);
        // Os itens, que não foram mexidos, continuam iguais.
        $this->assertSame(ServicosPadrao::SERVICOS[2]['itens'], Servico::find(3)->itens);
    }

    public function test_restaurar_servicos_originais(): void
    {
        $this->seed(ServicoSeeder::class);
        $this->actingAs(User::factory()->create());
        Servico::find(1)->delete();
        Servico::find(2)->update(['titulo' => 'Mudado']);

        Livewire::test(ManageServicos::class)->callAction('restaurarServicos');

        $this->assertSame(ServicosPadrao::SERVICOS, $this->servicosDoJs());
    }
}
