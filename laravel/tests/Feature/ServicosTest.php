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

    /** Títulos dos cards na ordem em que aparecem na página. */
    private function titulosDosCards(string $endereco): array
    {
        preg_match_all('#<h3 class="card-title">([^<]+)</h3>#', $this->get($endereco)->assertOk()->getContent(), $m);

        return array_map('html_entity_decode', $m[1]);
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

    // ---------- Página de serviços (no servidor, sem JavaScript) ----------

    public function test_pagina_responde_com_o_conteudo_original(): void
    {
        $response = $this->get('/servicos')
            ->assertOk()
            ->assertSee('<title>Serviços | Clinitran Exames</title>', false)
            ->assertSee('<h1 id="tituloPagina">Nossos serviços</h1>', false)
            ->assertSee('toque em <strong>Saiba mais</strong> para ver', false)
            ->assertSee('value="habilitacao"', false)
            ->assertSee('<li class="breadcrumb-item active" aria-current="page">Serviços</li>', false)
            ->assertSee('6 serviço(s) encontrado(s).')
            ->assertDontSee('js/servicos.js')
            ->assertDontSee('modalServico');

        $this->assertMatchesRegularExpression('#<body\s+class="pagina-interna"\s*>#', $response->getContent());
    }

    public function test_sem_servicos_no_banco_mostra_os_originais(): void
    {
        $this->assertSame(array_column(ServicosPadrao::SERVICOS, 'titulo'), $this->titulosDosCards('/servicos'));
    }

    public function test_filtra_por_categoria(): void
    {
        $this->seed(ServicoSeeder::class);

        $this->assertSame(['Exame médico', 'Exame psicotécnico'], $this->titulosDosCards('/servicos?categoria=exames'));
        $this->get('/servicos?categoria=exames')
            ->assertSee('class="btn btn-filtro ativo" aria-pressed="true">Exames</button>', false);

        // Categoria inventada é ignorada.
        $this->assertCount(6, $this->titulosDosCards('/servicos?categoria=inventada'));
    }

    public function test_busca_ignora_acentos_e_maiusculas_e_olha_os_itens(): void
    {
        $this->seed(ServicoSeeder::class);

        $this->assertSame(['Exame psicotécnico', 'Renovação da CNH', 'Primeira habilitação', 'Adição e mudança de categoria'],
            $this->titulosDosCards('/servicos?busca=PSICOTECNICO'));
        // "toxicológico" só aparece nos itens de dois serviços.
        $this->assertSame(['Adição e mudança de categoria', 'Orientação completa'], $this->titulosDosCards('/servicos?busca=toxicologico'));
        // Busca + categoria.
        $this->assertSame(['Orientação completa'], $this->titulosDosCards('/servicos?busca=toxicologico&categoria=orientacao'));
    }

    public function test_sem_resultado_mostra_aviso(): void
    {
        $this->get('/servicos?busca=xyz')
            ->assertSee('0 serviço(s) encontrado(s).')
            ->assertSee('Nenhum serviço encontrado.');
    }

    public function test_busca_digitada_volta_escapada_no_campo(): void
    {
        $this->get('/servicos?busca='.urlencode('"><script>alert(1)</script>'))
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_respeita_ativo_e_ordem(): void
    {
        $this->seed(ServicoSeeder::class);
        Servico::find(1)->update(['ativo' => false]);
        Servico::find(6)->update(['ordem' => 0]);

        $titulos = $this->titulosDosCards('/servicos');

        $this->assertNotContains('Exame médico', $titulos);
        $this->assertSame('Orientação completa', $titulos[0]);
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

    // ---------- Página de cada serviço (antes era um modal) ----------

    public function test_pagina_do_servico(): void
    {
        $this->seed(ServicoSeeder::class);

        $this->get('/servicos/2')
            ->assertOk()
            ->assertSee('<title>Exame psicotécnico | Clinitran Exames</title>', false)
            ->assertSee('<li>Entrevista com o(a) psicólogo(a)</li>', false)
            ->assertSee('primeira habilitação e motoristas profissionais')
            ->assertSee('<a href="'.route('servicos').'">Serviços</a>', false)
            ->assertSee(e(route('contato', ['assunto' => 'Primeira habilitação', 'mensagem' => 'Olá! Gostaria de agendar: Exame psicotécnico.'])), false);
    }

    public function test_servico_inativo_ou_inexistente_da_404(): void
    {
        $this->seed(ServicoSeeder::class);
        Servico::find(3)->update(['ativo' => false]);

        $this->get('/servicos/3')->assertNotFound();
        $this->get('/servicos/999')->assertNotFound();
    }

    public function test_cards_levam_a_pagina_do_servico(): void
    {
        $this->get('/servicos')->assertSee('href="'.route('servicos.detalhe', 4).'"', false);
    }

    public function test_links_antigos_do_modal_redirecionam(): void
    {
        $this->get('/servicos?servico=2')->assertStatus(301)->assertRedirect(route('servicos.detalhe', 2));
        $this->get('/paginas/servicos.html?servico=5')->assertRedirect(route('servicos', ['servico' => 5]));
    }

    // ---------- Destaques da página inicial ----------

    public function test_pagina_inicial_mostra_os_destaques_no_servidor(): void
    {
        $this->seed(ServicoSeeder::class);
        Servico::find(6)->update(['destaque' => true]);
        Servico::find(1)->update(['destaque' => false]);

        $this->assertSame(['Exame psicotécnico', 'Renovação da CNH', 'Orientação completa'], $this->titulosDosCards('/'));
        $this->get('/')->assertDontSee('js/inicio.js')->assertDontSee('paginas/servicos.html');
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
        $this->get('/servicos')->assertSee('Exame toxicológico');
        $this->get(route('servicos.detalhe', $novo->id))->assertOk()->assertSee('Resultado em até 15 dias');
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

        $this->assertSame(array_column(ServicosPadrao::SERVICOS, 'titulo'), Servico::orderBy('ordem')->pluck('titulo')->all());
        $this->assertSame([1, 2, 3, 4, 5, 6], Servico::orderBy('ordem')->pluck('id')->all());
    }
}
