<?php

namespace Tests\Feature;

use App\Filament\Resources\Duvidas\Pages\ManageDuvidas;
use App\Models\Contato;
use App\Models\Duvida;
use App\Models\Texto;
use App\Models\User;
use Database\Seeders\ContatoSeeder;
use Database\Seeders\DuvidaSeeder;
use Database\Seeders\TextoSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DuvidasTest extends TestCase
{
    use RefreshDatabase;

    // ---------- Página ----------

    public function test_pagina_responde_com_o_conteudo_original(): void
    {
        $response = $this->get('/duvidas')
            ->assertOk()
            ->assertSee('<title>Dúvidas frequentes | Clinitran Exames</title>', false)
            ->assertSee('<h1 id="tituloPagina">Perguntas frequentes</h1>', false)
            ->assertSee('O que devo levar no dia do exame?')
            ->assertSee('Vocês fazem o exame toxicológico?')
            ->assertSee('<a href="/simulador">simulador</a>', false)
            ->assertSee('Respondemos pelo WhatsApp de segunda a sexta, das 8h às 17h.')
            ->assertSee('https://wa.me/5527998330777');

        $this->assertMatchesRegularExpression('#<body\s+class="pagina-interna"\s*>#', $response->getContent());
    }

    public function test_so_a_primeira_pergunta_vem_aberta(): void
    {
        $html = $this->get('/duvidas')->getContent();

        // <details name="duvidas">: abrir uma fecha as outras, sem JavaScript.
        $this->assertSame(6, substr_count($html, '<details class="accordion-item" name="duvidas"'));
        $this->assertSame(1, preg_match_all('#<details class="accordion-item" name="duvidas" id="duvida\d+"\s+open\s*>#', $html));
        $this->assertMatchesRegularExpression('#id="duvida1"\s+open#', $html);
        $this->assertStringContainsString('id="duvida6"', $html);
        $this->assertStringNotContainsString('data-bs-toggle', $html);
    }

    public function test_perguntas_seguem_o_painel(): void
    {
        $this->seed(DuvidaSeeder::class);
        Duvida::where('ordem', 1)->update(['ativo' => false]);
        Duvida::where('ordem', 6)->update(['ordem' => 0]);

        $html = $this->get('/duvidas')->getContent();

        $this->assertStringNotContainsString('O que devo levar no dia do exame?', $html);
        $this->assertLessThan(
            strpos($html, 'Minha CNH está vencida'),
            strpos($html, 'Vocês fazem o exame toxicológico?'),
        );
    }

    public function test_horario_e_whatsapp_acompanham_os_dados_de_contato(): void
    {
        $this->seed(ContatoSeeder::class);
        Contato::first()->update(['abre' => 7, 'fecha' => 18, 'whatsapp' => '11912345678']);

        $this->get('/duvidas')
            ->assertSee('das 7h às 18h.')
            ->assertSee('https://wa.me/5511912345678');

        $this->get('/')->assertSee('Atendemos de segunda a sexta, das 7h às 18h, na Vila Nova');
    }

    public function test_resposta_escapa_html_e_bloqueia_link_javascript(): void
    {
        $this->seed(DuvidaSeeder::class);
        Duvida::first()->update(['resposta' => "<script>alert(1)</script>\n\nVeja [aqui](javascript:alert(2)) e **ok**."]);

        $this->get('/duvidas')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('href="javascript:', false)
            ->assertSee('<strong>ok</strong>', false);
    }

    public function test_textos_da_pagina_vem_do_banco(): void
    {
        $this->seed(TextoSeeder::class);
        Texto::where('pagina', 'duvidas')->where('chave', 'lateral.titulo')->first()->update(['valor' => 'Precisa de ajuda?']);

        $this->get('/duvidas')->assertSee('<h2 class="h4">Precisa de ajuda?</h2>', false);
    }

    public function test_endereco_antigo_redireciona(): void
    {
        $this->get('/paginas/duvidas.html')->assertStatus(301)->assertRedirect(route('duvidas'));
    }

    public function test_links_do_site_apontam_para_a_nova_pagina(): void
    {
        $this->get('/')
            ->assertSee('href="'.route('duvidas').'"', false)
            ->assertDontSee('paginas/duvidas.html');
    }

    // ---------- Painel ----------

    public function test_visitante_sem_login_e_mandado_para_o_login(): void
    {
        $this->get('/admin/duvidas')->assertRedirect('/admin/login');
    }

    public function test_criar_e_editar_pergunta_pelo_painel(): void
    {
        $this->seed(DuvidaSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageDuvidas::class)
            ->callAction('create', data: ['pergunta' => 'Aceitam cartão?', 'resposta' => 'Sim, **débito e crédito**.', 'ativo' => true])
            ->assertHasNoFormErrors()
            ->callAction(TestAction::make('edit')->table(Duvida::where('ordem', 2)->first()), data: ['pergunta' => 'CNH vencida: e agora?'])
            ->assertHasNoFormErrors();

        $this->assertSame(7, Duvida::where('pergunta', 'Aceitam cartão?')->value('ordem'));

        $this->get('/duvidas')
            ->assertSee('Aceitam cartão?')
            ->assertSee('<strong>débito e crédito</strong>', false)
            ->assertSee('CNH vencida: e agora?');
    }

    public function test_painel_exige_pergunta_e_resposta(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageDuvidas::class)
            ->callAction('create', data: ['pergunta' => '', 'resposta' => ''])
            ->assertHasFormErrors(['pergunta' => 'required', 'resposta' => 'required']);
    }

    public function test_restaurar_perguntas_originais(): void
    {
        $this->seed(DuvidaSeeder::class);
        $this->actingAs(User::factory()->create());
        Duvida::first()->delete();

        Livewire::test(ManageDuvidas::class)->callAction('restaurarDuvidas');

        $this->assertSame(6, Duvida::where('ativo', true)->count());
        $this->get('/duvidas')->assertSee('O que devo levar no dia do exame?');
    }
}
