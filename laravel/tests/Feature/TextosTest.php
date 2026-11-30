<?php

namespace Tests\Feature;

use App\Conteudo\TextosPadrao;
use App\Filament\Resources\Textos\Pages\ManageTextos;
use App\Models\Texto;
use App\Models\User;
use Database\Seeders\TextoSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TextosTest extends TestCase
{
    use RefreshDatabase;

    private function texto(string $chave): Texto
    {
        return Texto::where('pagina', 'inicio')->where('chave', $chave)->firstOrFail();
    }

    // ---------- Site ----------

    public function test_seeder_cria_todos_os_textos_da_pagina_inicial(): void
    {
        $this->seed(TextoSeeder::class);

        $this->assertSame(
            count(TextosPadrao::PAGINAS['inicio']),
            Texto::where('pagina', 'inicio')->count(),
        );
    }

    public function test_pagina_mostra_o_texto_editado(): void
    {
        $this->seed(TextoSeeder::class);
        $this->get('/')->assertSee('Bem-vindo à Clinitran.');

        $this->texto('hero.titulo')->update(['valor' => 'Olá, motorista!']);

        $this->get('/')
            ->assertSee('Olá, motorista!')
            ->assertDontSee('Bem-vindo à Clinitran.');
    }

    public function test_titulo_da_aba_vem_do_banco(): void
    {
        $this->seed(TextoSeeder::class);
        $this->texto('seo.titulo')->update(['valor' => 'Clinitran | Teste']);

        $this->get('/')
            ->assertSee('<title>Clinitran | Teste</title>', false)
            ->assertSee('<meta property="og:title" content="Clinitran | Teste">', false);
    }

    public function test_html_digitado_no_texto_e_escapado(): void
    {
        $this->seed(TextoSeeder::class);
        $this->texto('chamada.titulo')->update(['valor' => '<script>alert(1)</script>']);

        $this->get('/')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_faixa_ignora_linhas_vazias(): void
    {
        $this->seed(TextoSeeder::class);
        $this->texto('faixa.itens')->update(['valor' => "Exame médico\n\n  \nPsicotécnico\n"]);

        $html = $this->get('/')->getContent();

        // 2 itens x 4 repetições da faixa.
        $this->assertSame(8, substr_count($html, '<i class="bi bi-circle-fill"></i>'));
        $this->assertStringNotContainsString('<span></span><i class="bi bi-circle-fill">', $html);
    }

    public function test_sem_textos_no_banco_usa_os_originais(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Sua CNH começa com um bom exame.');
    }

    public function test_seeder_nao_desfaz_textos_alterados_pelo_cliente(): void
    {
        $this->seed(TextoSeeder::class);
        $this->texto('hero.titulo')->update(['valor' => 'Alterado']);

        $this->seed(TextoSeeder::class);

        $this->assertSame('Alterado', $this->texto('hero.titulo')->valor);
    }

    // ---------- Painel ----------

    public function test_visitante_sem_login_e_mandado_para_o_login(): void
    {
        $this->get('/admin/textos')->assertRedirect('/admin/login');
    }

    public function test_usuario_logado_ve_os_textos_agrupados(): void
    {
        $this->seed(TextoSeeder::class);

        $this->actingAs(User::factory()->create())
            ->get('/admin/textos')
            ->assertOk()
            ->assertSee('Topo da página')
            ->assertSee('Bem-vindo à Clinitran.');
    }

    public function test_editar_pelo_painel_muda_a_pagina(): void
    {
        $this->seed(TextoSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageTextos::class)
            ->callAction(TestAction::make('edit')->table($this->texto('hero.destaque')), data: ['valor' => 'Exames rápidos e sem complicação.'])
            ->assertHasNoFormErrors();

        $this->get('/')->assertSee('Exames rápidos e sem complicação.');
    }

    public function test_editar_paragrafo_e_lista_pelo_painel(): void
    {
        $this->seed(TextoSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageTextos::class)
            ->callAction(TestAction::make('edit')->table($this->texto('hero.texto')), data: ['valor' => 'Novo parágrafo de apresentação.'])
            ->assertHasNoFormErrors()
            ->callAction(TestAction::make('edit')->table($this->texto('faixa.itens')), data: ['valor' => "Item A\nItem B"])
            ->assertHasNoFormErrors();

        $this->get('/')
            ->assertSee('Novo parágrafo de apresentação.')
            ->assertSee('<span>Item B</span>', false);
    }

    public function test_painel_recusa_texto_vazio_ou_longo_demais(): void
    {
        $this->seed(TextoSeeder::class);
        $this->actingAs(User::factory()->create());
        $registro = $this->texto('hero.titulo');

        Livewire::test(ManageTextos::class)
            ->callAction(TestAction::make('edit')->table($registro), data: ['valor' => ''])
            ->assertHasFormErrors(['valor' => 'required']);

        Livewire::test(ManageTextos::class)
            ->callAction(TestAction::make('edit')->table($registro), data: ['valor' => str_repeat('a', 151)])
            ->assertHasFormErrors(['valor' => 'max']);

        $this->assertSame('Bem-vindo à Clinitran.', $registro->fresh()->valor);
    }

    public function test_restaurar_texto_original(): void
    {
        $this->seed(TextoSeeder::class);
        $this->actingAs(User::factory()->create());
        $registro = $this->texto('chamada.titulo');
        $registro->update(['valor' => 'Outro título']);

        Livewire::test(ManageTextos::class)
            ->callAction(TestAction::make('restaurarOriginal')->table($registro));

        $this->assertSame('Pronto para agendar o seu exame?', $registro->fresh()->valor);
    }

    public function test_nao_permite_criar_nem_excluir_textos(): void
    {
        $this->seed(TextoSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageTextos::class)
            ->assertActionDoesNotExist('create')
            ->assertActionDoesNotExist(TestAction::make('delete')->table($this->texto('hero.titulo')));
    }
}
